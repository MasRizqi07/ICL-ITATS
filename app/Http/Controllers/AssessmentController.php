<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssessmentRequest;
use App\Models\Assessment;
use App\Models\AssessmentAttempt;
use App\Models\AssessmentResult;
use App\Services\ReassessmentService;
use App\Traits\ResolvesCareer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AssessmentController extends Controller
{
    use ResolvesCareer;

    public function __construct(protected ReassessmentService $reassessmentService) {}

    public function show(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);

        if (! $career) {
            return redirect()->route('careers.index')->with('error', 'Pilih target karier terlebih dahulu untuk mengikuti asesmen mandiri.');
        }

        $assessment = Assessment::where('career_id', $career->id)
            ->with(['items' => fn ($q) => $q->orderBy('position')->with('competency')])
            ->first();

        $latestAttempt = $assessment
            ? $user->assessmentAttempts()
                ->where('assessment_id', $assessment->id)
                ->with('results')
                ->latest('submitted_at')
                ->first()
            : null;

        $previousScores = $latestAttempt
            ? $latestAttempt->results->pluck('score', 'competency_id')->map(fn ($v) => (int) round((float) $v))->all()
            : [];

        return view('pages.assessment.take', compact('career', 'assessment', 'latestAttempt', 'previousScores'));
    }

    public function store(StoreAssessmentRequest $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);

        if (! $career) {
            return redirect()->route('careers.index')->with('error', 'Pilih target karier terlebih dahulu.');
        }

        $assessment = Assessment::where('career_id', $career->id)->with('items')->firstOrFail();

        $answers = $request->validated()['scores'];
        $itemsByCompetency = $assessment->items->keyBy('competency_id');
        $validCompetencyIds = $itemsByCompetency->keys()->toArray();
        $submittedCompIds = array_keys($answers);

        $invalidCompIds = array_diff($submittedCompIds, $validCompetencyIds);
        if (! empty($invalidCompIds)) {
            throw ValidationException::withMessages([
                'scores' => 'Terdapat butir penilaian yang tidak termasuk dalam instrumen asesmen aktif.',
            ]);
        }

        $missingCompIds = array_diff($validCompetencyIds, $submittedCompIds);
        if (! empty($missingCompIds)) {
            throw ValidationException::withMessages([
                'scores' => 'Harap lengkapi seluruh butir asesmen kompetensi yang tersedia.',
            ]);
        }

        // Prevent accidental double-click submissions within 3 seconds.
        $recentAttempt = AssessmentAttempt::where('user_id', $user->id)
            ->where('assessment_id', $assessment->id)
            ->where('created_at', '>=', now()->subSeconds(3))
            ->first();

        if ($recentAttempt) {
            return redirect()->route('skill-gaps')->with('success', 'Asesmen mandiri berhasil disubmit.');
        }

        DB::transaction(function () use ($user, $career, $assessment, $answers, $itemsByCompetency) {
            $attempt = AssessmentAttempt::create([
                'user_id' => $user->id,
                'assessment_id' => $assessment->id,
                'career_id' => $career->id,
                'status' => 'completed',
                'submitted_at' => now(),
            ]);

            foreach ($answers as $competencyId => $score) {
                $item = $itemsByCompetency->get($competencyId);
                $maxScore = $item ? (float) $item->max_score : 5.0;

                AssessmentResult::create([
                    'attempt_id' => $attempt->id,
                    'competency_id' => $competencyId,
                    'score' => (float) $score,
                    'max_score' => $maxScore,
                    'explanation' => "Penilaian mandiri mahasiswa: skor {$score}/{$maxScore}",
                ]);
            }

            $this->reassessmentService->createSnapshot($user, $career);
        });

        return redirect()->route('skill-gaps')->with('success', 'Asesmen mandiri berhasil disimpan dan snapshot penilaian baru telah diterbitkan.');
    }
}
