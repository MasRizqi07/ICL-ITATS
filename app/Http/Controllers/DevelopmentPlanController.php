<?php

namespace App\Http\Controllers;

use App\Models\AiGeneration;
use App\Models\Competency;
use App\Models\DevelopmentActivity;
use App\Models\DevelopmentPlan;
use App\Projections\StudentReadinessProjector;
use App\Services\AiSupportService;
use App\Services\ScoringService;
use App\Traits\ResolvesCareer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class DevelopmentPlanController extends Controller
{
    use ResolvesCareer;

    public function __construct(
        protected AiSupportService $aiSupportService,
        protected ScoringService $scoringService,
        protected StudentReadinessProjector $readinessProjector
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);

        if (! $career) {
            return redirect()->route('careers.index')->with('error', 'Pilih target karier terlebih dahulu sebelum menyusun rencana pengembangan.');
        }

        $plan = DevelopmentPlan::firstOrCreate(
            ['user_id' => $user->id, 'career_id' => $career->id],
            ['status' => 'active']
        );

        $activities = $plan->activities()->with('competency', 'evidence')->latest()->get();
        $career->load('competencies');
        $competencies = $career->competencies->isNotEmpty()
            ? $career->competencies
            : Competency::orderBy('name')->get();
        $gaps = $this->scoringService->calculateGap($user, $career);
        $userEvidence = $user->evidence()->latest()->get();
        $aiGenerations = AiGeneration::where('user_id', $user->id)
            ->where('purpose', 'development_activity_suggestion')
            ->latest()
            ->take(5)
            ->get();

        return view('pages.development.index', compact(
            'career',
            'plan',
            'activities',
            'competencies',
            'gaps',
            'userEvidence',
            'aiGenerations'
        ));
    }

    public function storeActivity(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);
        if (! $career) {
            return redirect()->route('careers.index')->with('error', 'Pilih target karier terlebih dahulu.');
        }

        $plan = DevelopmentPlan::firstOrCreate(
            ['user_id' => $user->id, 'career_id' => $career->id],
            ['status' => 'active']
        );

        $validated = $request->validate([
            'competency_id' => ['required', 'uuid', 'exists:competencies,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'expected_evidence' => ['nullable', 'string', 'max:5000'],
            'priority' => ['required', 'string', Rule::in(['high', 'medium', 'low'])],
            'target_date' => ['nullable', 'date'],
        ]);

        DevelopmentActivity::create([
            'plan_id' => $plan->id,
            'competency_id' => $validated['competency_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'expected_evidence' => $validated['expected_evidence'] ?? null,
            'priority' => $validated['priority'],
            'status' => 'in_progress',
            'target_date' => $validated['target_date'] ?? null,
        ]);

        $this->readinessProjector->rebuildForStudent($user, $career);

        return redirect()->route('development-plans.index')->with('success', 'Aktivitas pengembangan berhasil ditambahkan.');
    }

    public function generateFromGaps(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);
        if (! $career) {
            return redirect()->route('careers.index')->with('error', 'Pilih target karier terlebih dahulu.');
        }

        $plan = DevelopmentPlan::firstOrCreate(
            ['user_id' => $user->id, 'career_id' => $career->id],
            ['status' => 'active']
        );

        $gaps = $this->scoringService->calculateGap($user, $career);
        $existingCompIds = $plan->activities()
            ->where('status', '!=', 'completed')
            ->pluck('competency_id')
            ->all();

        $createdCount = 0;
        DB::transaction(function () use ($plan, $gaps, $existingCompIds, &$createdCount) {
            foreach ($gaps as $gapItem) {
                if ($gapItem['gap'] <= 0 || in_array($gapItem['competency_id'], $existingCompIds, true)) {
                    continue;
                }

                DevelopmentActivity::create([
                    'plan_id' => $plan->id,
                    'competency_id' => $gapItem['competency_id'],
                    'title' => "Penguatan {$gapItem['name']} (Target Level {$gapItem['required_level']})",
                    'description' => "Susun praktik terapan untuk menutup selisih {$gapItem['gap']} tingkat pada kompetensi {$gapItem['name']} dan dokumentasikan hasilnya untuk verifikasi reviewer.",
                    'expected_evidence' => 'Repositori proyek, laporan praktik, atau sertifikat pelatihan terkait.',
                    'priority' => $gapItem['priority'] ?? 'medium',
                    'status' => 'not_started',
                    'target_date' => now()->addWeeks(max(2, (int) ceil($gapItem['gap'] * 2)))->toDateString(),
                ]);
                $createdCount++;
            }
        });

        $this->readinessProjector->rebuildForStudent($user, $career);

        $msg = $createdCount > 0
            ? "{$createdCount} aktivitas otomatis dibuat berdasarkan prioritas skill gap Anda."
            : 'Seluruh kompetensi dengan skill gap sudah memiliki aktivitas aktif.';

        return redirect()->route('development-plans.index')->with('success', $msg);
    }

    public function updateActivityStatus(Request $request, string $id)
    {
        $user = Auth::user();
        $activity = DevelopmentActivity::with('plan', 'evidence')->whereHas('plan', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($id);

        Gate::authorize('update', $activity);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['not_started', 'in_progress', 'blocked', 'completed'])],
            'reflection' => ['nullable', 'string', 'max:5000'],
            'override_reason' => ['nullable', 'string', 'max:2000'],
            'evidence_ids' => ['nullable', 'array'],
            'evidence_ids.*' => ['uuid', 'exists:evidence,id'],
        ]);

        $status = $validated['status'];
        $reflection = trim((string) ($validated['reflection'] ?? ''));
        $overrideReason = trim((string) ($validated['override_reason'] ?? ''));
        $incomingEvidenceIds = $validated['evidence_ids'] ?? [];

        // Validate that attached evidence belongs strictly to the acting student.
        if (! empty($incomingEvidenceIds)) {
            $ownedCount = $user->evidence()->whereIn('id', $incomingEvidenceIds)->count();
            if ($ownedCount !== count($incomingEvidenceIds)) {
                abort(403, 'Anda hanya dapat menautkan bukti kemampuan milik Anda sendiri.');
            }
        }

        if ($status === 'completed') {
            $hasEvidence = ! empty($incomingEvidenceIds) || $activity->evidence->isNotEmpty();
            $hasExplanation = $reflection !== '' || $overrideReason !== '' || trim((string) $activity->reflection) !== '';
            if (! $hasEvidence && ! $hasExplanation) {
                return back()->withErrors([
                    'reflection' => 'Untuk menyelesaikan aktivitas, tautkan minimal satu bukti kemampuan atau tuliskan refleksi/alasan penyelesaian.',
                ]);
            }
        }

        DB::transaction(function () use ($activity, $status, $reflection, $overrideReason, $incomingEvidenceIds) {
            $activity->update([
                'status' => $status,
                'completed_at' => $status === 'completed' ? now() : null,
                'reflection' => $reflection !== '' ? $reflection : $activity->reflection,
                'override_reason' => $overrideReason !== '' ? $overrideReason : $activity->override_reason,
            ]);

            if (! empty($incomingEvidenceIds)) {
                $activity->evidence()->syncWithoutDetaching($incomingEvidenceIds);
            }
        });

        $career = $this->getCurrentCareer($request);
        if ($career) {
            $this->readinessProjector->rebuildForStudent($user, $career);
        }

        return redirect()->route('development-plans.index')->with('success', 'Status aktivitas berhasil diperbarui.');
    }

    public function destroyActivity(Request $request, string $id)
    {
        $user = Auth::user();
        $activity = DevelopmentActivity::with('plan')->whereHas('plan', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->findOrFail($id);

        Gate::authorize('delete', $activity);
        $activity->delete();

        $career = $this->getCurrentCareer($request);
        if ($career) {
            $this->readinessProjector->rebuildForStudent($user, $career);
        }

        return redirect()->route('development-plans.index')->with('success', 'Aktivitas berhasil dihapus dari rencana pengembangan.');
    }

    public function aiSuggest(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);

        $validated = $request->validate([
            'competency_id' => ['nullable', 'uuid', 'exists:competencies,id'],
            'gap' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'purpose' => ['nullable', 'string', Rule::in(['development_activity_suggestion', 'gap_explanation', 'evidence_summary'])],
        ]);

        $competency = ! empty($validated['competency_id']) ? Competency::find($validated['competency_id']) : null;
        $gap = isset($validated['gap']) ? (float) $validated['gap'] : null;

        if (! $competency && $career) {
            $gaps = $this->scoringService->calculateGap($user, $career);
            $top = collect($gaps)->first(fn (array $g) => $g['gap'] > 0) ?? ($gaps[0] ?? null);
            if ($top) {
                $competency = Competency::find($top['competency_id']);
                $gap = $gap ?? (float) $top['gap'];
            }
        }

        $res = $this->aiSupportService->generateSuggestions(
            $user,
            $competency ? $competency->name : 'Kompetensi Karier Target',
            $gap ?? 1.5,
            $career,
            $competency,
            $validated['purpose'] ?? 'development_activity_suggestion'
        );

        if ($request->expectsJson()) {
            return response()->json($res);
        }

        return redirect()
            ->route('development-plans.index')
            ->with('success', 'Draf saran AI berhasil dibuat. Tinjau lalu pilih Terima, Edit, atau Tolak.');
    }

    public function acceptAiSuggestion(Request $request, string $id)
    {
        $user = Auth::user();
        $generation = AiGeneration::findOrFail($id);
        Gate::authorize('review', $generation);

        $career = $this->getCurrentCareer($request);
        if (! $career) {
            return redirect()->route('careers.index')->with('error', 'Pilih target karier terlebih dahulu.');
        }

        $editedPayload = null;
        if ($request->filled('title') || $request->filled('description')) {
            $editedPayload = $request->validate([
                'competency_id' => ['nullable', 'uuid', 'exists:competencies,id'],
                'title' => ['required', 'string', 'max:255'],
                'description' => ['required', 'string', 'max:5000'],
                'expected_evidence' => ['nullable', 'string', 'max:5000'],
                'priority' => ['nullable', 'string', Rule::in(['high', 'medium', 'low'])],
            ]);
        }

        $this->aiSupportService->acceptSuggestion($user, $generation, $career, $editedPayload);
        $this->readinessProjector->rebuildForStudent($user, $career);

        return redirect()
            ->route('development-plans.index')
            ->with('success', 'Saran AI diterima dan ditambahkan ke daftar aktivitas pengembangan Anda.');
    }

    public function rejectAiSuggestion(string $id)
    {
        $generation = AiGeneration::findOrFail($id);
        Gate::authorize('review', $generation);

        $this->aiSupportService->rejectSuggestion($generation);

        return redirect()
            ->route('development-plans.index')
            ->with('success', 'Saran AI ditolak dan dicatat pada riwayat review.');
    }
}
