<?php

namespace App\Http\Controllers;

use App\Models\AiGeneration;
use App\Models\Career;
use App\Models\Competency;
use App\Models\Evidence;
use App\Models\InstitutionAnalyticsProjection;
use App\Models\Reassessment;
use App\Models\StudentReadinessProjection;
use App\Models\SupportTicket;
use App\Models\User;
use App\Projections\StudentReadinessProjector;
use App\Services\ScoringService;
use App\Traits\ResolvesCareer;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    use ResolvesCareer;

    public function __construct(
        protected ScoringService $scoringService,
        protected StudentReadinessProjector $readinessProjector
    ) {}

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isReviewer()) {
            $pendingEvidence = Evidence::where('validation_status', 'pending')
                ->with('user', 'competencies')
                ->latest()
                ->paginate(10);
            $verifiedCount = Evidence::where('validation_status', 'verified')->count();
            $revisionCount = Evidence::where('validation_status', 'needs_revision')->count();
            $recentReviewed = Evidence::whereIn('validation_status', ['verified', 'needs_revision'])
                ->with('user', 'competencies', 'reviewer')
                ->latest('updated_at')
                ->take(5)
                ->get();

            return view('pages.reviewer.dashboard', compact(
                'user',
                'pendingEvidence',
                'verifiedCount',
                'revisionCount',
                'recentReviewed'
            ));
        }

        if ($user->isAdmin()) {
            $careers = Career::withCount('competencies')->latest()->get();
            $careersCount = $careers->count();
            $publishedCareersCount = $careers->where('status', 'published')->count();
            $studentsCount = User::where('role', 'student')->count();
            $evidenceCount = Evidence::count();
            $competenciesCount = Competency::count();
            $openTicketsCount = SupportTicket::where('status', 'open')->count();
            $analytics = InstitutionAnalyticsProjection::with('career')->orderByDesc('students_count')->get();

            return view('pages.admin.dashboard', compact(
                'user',
                'careers',
                'careersCount',
                'publishedCareersCount',
                'studentsCount',
                'evidenceCount',
                'competenciesCount',
                'openTicketsCount',
                'analytics'
            ));
        }

        $career = $this->getCurrentCareer();
        $career?->load('competencies');
        $gaps = $career ? $this->scoringService->calculateGap($user, $career) : [];
        $summary = $this->scoringService->summarizeReadiness($gaps);

        $projection = null;
        if ($career) {
            $projection = StudentReadinessProjection::where('user_id', $user->id)
                ->where('career_id', $career->id)
                ->first() ?? $this->readinessProjector->rebuildForStudent($user, $career);
        }

        $verifiedEvidence = $user->evidence()->where('validation_status', 'verified')->count();
        $pendingEvidence = $user->evidence()->where('validation_status', 'pending')->count();
        $needsRevisionEvidence = $user->evidence()->where('validation_status', 'needs_revision')->count();

        $latestReassessment = $career
            ? Reassessment::where('user_id', $user->id)
                ->where('career_id', $career->id)
                ->with('snapshots.competency', 'diffs')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first()
            : null;

        $reassessmentCount = $career
            ? Reassessment::where('user_id', $user->id)->where('career_id', $career->id)->count()
            : 0;

        $plan = $career
            ? $user->developmentPlans()
                ->where('career_id', $career->id)
                ->where('status', 'active')
                ->with('activities.competency')
                ->first()
            : null;

        $latestAiGeneration = AiGeneration::where('user_id', $user->id)
            ->latest()
            ->first();

        $hasAssessment = $career
            ? $user->assessmentAttempts()->where('career_id', $career->id)->exists()
            : false;

        $nextAction = $this->resolveNextBestAction(
            $career,
            $hasAssessment,
            $needsRevisionEvidence,
            $summary,
            $plan?->activities->where('status', '!=', 'completed')->count() ?? 0
        );

        return view('pages.student.dashboard', compact(
            'user',
            'career',
            'gaps',
            'summary',
            'projection',
            'verifiedEvidence',
            'pendingEvidence',
            'needsRevisionEvidence',
            'latestReassessment',
            'reassessmentCount',
            'plan',
            'latestAiGeneration',
            'nextAction'
        ));
    }

    private function resolveNextBestAction(?Career $career, bool $hasAssessment, int $needsRevisionCount, array $summary, int $openActivities): array
    {
        if (! $career) {
            return [
                'label' => 'Pilih Target Karier Pertama',
                'reason' => 'Anda belum memilih profil karier aktif. Pilih karier untuk membuka peta kompetensi dan asesmen.',
                'route' => route('careers.index'),
                'cta' => 'Buka Katalog Karier',
                'tone' => 'blue',
            ];
        }

        if (! $hasAssessment) {
            return [
                'label' => 'Selesaikan Asesmen Mandiri Awal',
                'reason' => "Belum ada skor baseline untuk {$career->name}. Kerjakan asesmen agar sistem dapat menghitung skill gap.",
                'route' => route('assessment.show'),
                'cta' => 'Mulai Asesmen Mandiri',
                'tone' => 'blue',
            ];
        }

        if ($needsRevisionCount > 0) {
            return [
                'label' => "Perbaiki {$needsRevisionCount} Bukti yang Perlu Revisi",
                'reason' => 'Dosen reviewer memberi catatan perbaikan pada portofolio Anda. Perbarui bukti agar nilai kompetensi naik.',
                'route' => route('evidence.index', ['status' => 'needs_revision']),
                'cta' => 'Tinjau Bukti Revisi',
                'tone' => 'red',
            ];
        }

        if (! empty($summary['top_gap'])) {
            $top = $summary['top_gap'];

            return [
                'label' => "Tutup Gap Prioritas: {$top['name']}",
                'reason' => "Selisih {$top['gap']} tingkat ({$top['current_level']}/{$top['required_level']}). Tambah bukti terukur atau tuntaskan aktivitas belajar terkait.",
                'route' => $openActivities > 0 ? route('development-plans.index') : route('evidence.create', ['competency' => $top['competency_id']]),
                'cta' => $openActivities > 0 ? 'Lanjutkan Rencana Aksi' : 'Unggah Bukti Kompetensi',
                'tone' => 'amber',
            ];
        }

        return [
            'label' => 'Kunci Snapshot Penilaian Ulang Terbaru',
            'reason' => 'Seluruh kompetensi target telah memenuhi level minimum. Rekam snapshot terbaru atau ekspor ringkasan progres.',
            'route' => route('reassessments.index'),
            'cta' => 'Buka Riwayat Reassessment',
            'tone' => 'teal',
        ];
    }
}
