<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewEvidenceRequest;
use App\Models\Career;
use App\Models\Evidence;
use App\Models\Feedback;
use App\Models\User;
use App\Services\ReassessmentService;
use App\Services\ScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class ReviewerController extends Controller
{
    public function __construct(
        protected ReassessmentService $reassessmentService,
        protected ScoringService $scoringService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $tab = in_array($request->query('tab'), ['pending', 'history'], true) ? $request->query('tab') : 'pending';
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $pendingCount = Evidence::where('validation_status', 'pending')->count();
        $verifiedCount = Evidence::where('validation_status', 'verified')->count();
        $revisionCount = Evidence::where('validation_status', 'needs_revision')->count();

        $pendingQuery = Evidence::where('validation_status', 'pending')
            ->with('user', 'competencies')
            ->latest();

        $historyQuery = Evidence::whereIn('validation_status', ['verified', 'needs_revision'])
            ->with('user', 'competencies', 'reviewer')
            ->latest('updated_at');

        if ($statusFilter !== '' && in_array($statusFilter, ['verified', 'needs_revision'], true)) {
            $historyQuery->where('validation_status', $statusFilter);
        }

        if ($search !== '') {
            $applySearch = function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            };
            $pendingQuery->where($applySearch);
            $historyQuery->where($applySearch);
        }

        $pendingEvidence = $pendingQuery->paginate(10, ['*'], 'pending_page')->withQueryString();
        $reviewedEvidence = $historyQuery->paginate(10, ['*'], 'history_page')->withQueryString();

        return view('pages.reviewer.index', compact(
            'user',
            'tab',
            'search',
            'statusFilter',
            'pendingEvidence',
            'reviewedEvidence',
            'pendingCount',
            'verifiedCount',
            'revisionCount'
        ));
    }

    public function showEvidence(string $id)
    {
        $evidence = Evidence::with('user.targetCareer', 'competencies', 'reviewer')->findOrFail($id);
        $student = $evidence->user;
        $studentCareer = $student?->targetCareer;
        $studentGaps = ($student && $studentCareer)
            ? $this->scoringService->calculateGap($student, $studentCareer)
            : [];

        return view('pages.reviewer.review_evidence', compact('evidence', 'studentCareer', 'studentGaps'));
    }

    public function reviewEvidence(ReviewEvidenceRequest $request, string $id)
    {
        $reviewer = Auth::user();
        $evidence = Evidence::with('user.reassessments.career', 'competencies')->findOrFail($id);

        Gate::authorize('review', $evidence);

        $validated = $request->validated();
        $status = $validated['validation_status'];
        $note = $validated['reviewer_note'] ?? null;

        DB::transaction(function () use ($reviewer, $evidence, $status, $note) {
            $evidence->update([
                'validation_status' => $status,
                'reviewer_id' => $reviewer->id,
                'reviewer_note' => $note,
            ]);

            if ($note) {
                Feedback::create([
                    'reviewer_id' => $reviewer->id,
                    'student_id' => $evidence->user_id,
                    'evidence_id' => $evidence->id,
                    'competency_id' => $evidence->competencies->first()?->id,
                    'body' => "Penilaian bukti [{$evidence->title}]: ".$note,
                    'decision_status' => $status,
                ]);
            }

            // Always prefer the student's current target career over older reassessment history.
            $career = $evidence->user->target_career_id
                ? Career::find($evidence->user->target_career_id)
                : $evidence->user->reassessments()->latest()->first()?->career;

            if ($career) {
                $this->reassessmentService->createSnapshot($evidence->user, $career);
            } else {
                Log::info("Skipping snapshot creation for user {$evidence->user_id}: no target career or prior reassessment found.");
            }
        });

        return redirect()->route('reviewer.index')->with('success', 'Keputusan verifikasi bukti berhasil disimpan dan snapshot mahasiswa diperbarui.');
    }

    public function showStudent(string $id)
    {
        $student = User::where('role', 'student')->with('targetCareer')->findOrFail($id);
        $career = $student->targetCareer;
        $gaps = $career ? $this->scoringService->calculateGap($student, $career) : [];
        $summary = $this->scoringService->summarizeReadiness($gaps);
        $evidence = $student->evidence()->with('competencies', 'reviewer')->latest()->get();
        $reassessments = $student->reassessments()->with('snapshots.competency')->latest()->take(5)->get();

        return view('pages.reviewer.student_show', compact(
            'student',
            'career',
            'gaps',
            'summary',
            'evidence',
            'reassessments'
        ));
    }
}
