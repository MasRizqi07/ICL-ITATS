<?php

namespace App\Http\Controllers;

use App\Models\Reassessment;
use App\Services\ReassessmentService;
use App\Services\ScoringService;
use App\Traits\ResolvesCareer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReassessmentController extends Controller
{
    use ResolvesCareer;

    public function __construct(
        protected ReassessmentService $reassessmentService,
        protected ScoringService $scoringService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);

        if (! $career) {
            return redirect()->route('careers.index')->with('error', 'Pilih target karier untuk melihat riwayat penilaian ulang.');
        }

        $reassessments = Reassessment::where('user_id', $user->id)
            ->where('career_id', $career->id)
            ->with('snapshots.competency', 'diffs.competency')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $selectedCurrentId = (string) $request->query('current', '');
        $selectedPreviousId = (string) $request->query('previous', '');

        $latestSnapshot = $selectedCurrentId !== ''
            ? ($reassessments->firstWhere('id', $selectedCurrentId) ?? $reassessments->first())
            : $reassessments->first();

        $previousSnapshot = $selectedPreviousId !== ''
            ? $reassessments->firstWhere('id', $selectedPreviousId)
            : ($latestSnapshot?->previous_id
                ? $reassessments->firstWhere('id', $latestSnapshot->previous_id)
                : $reassessments->skip(1)->first());

        $comparisonRows = [];
        if ($latestSnapshot) {
            $prevByComp = $previousSnapshot
                ? $previousSnapshot->snapshots->keyBy('competency_id')
                : collect();

            foreach ($latestSnapshot->snapshots as $snap) {
                $prevSnap = $prevByComp->get($snap->competency_id);
                $prevLevel = $prevSnap ? (float) $prevSnap->current_level : null;
                $currLevel = (float) $snap->current_level;
                $deltaLevel = $prevLevel !== null ? round($currLevel - $prevLevel, 2) : null;

                $comparisonRows[] = [
                    'competency_name' => $snap->competency?->name ?? 'Kompetensi',
                    'domain' => $snap->competency?->domain ?? 'Technical',
                    'required_level' => (float) $snap->required_level,
                    'previous_level' => $prevLevel,
                    'current_level' => $currLevel,
                    'delta_level' => $deltaLevel,
                    'gap' => (float) $snap->gap,
                    'status' => $snap->status,
                    'evidence_summary' => $snap->evidence_summary,
                    'explanation' => $snap->explanation,
                ];
            }
        }

        // Chronological series (oldest -> newest) for SVG longitudinal progress chart
        $timelineSeries = $reassessments
            ->reverse()
            ->values()
            ->map(function (Reassessment $r, int $idx) {
                $avgCurrent = round((float) $r->snapshots->avg('current_level'), 2);
                $avgRequired = round((float) $r->snapshots->avg('required_level'), 2);

                return [
                    'index' => $idx + 1,
                    'id' => $r->id,
                    'label' => 'S'.($idx + 1).' ('.$r->completed_at?->format('d M').')',
                    'date' => $r->completed_at?->format('d M Y, H:i') ?? '-',
                    'rule_version' => $r->rule_version,
                    'avg_current' => $avgCurrent,
                    'avg_required' => $avgRequired,
                ];
            })
            ->all();

        return view('pages.reassessment.index', compact(
            'career',
            'reassessments',
            'latestSnapshot',
            'previousSnapshot',
            'comparisonRows',
            'timelineSeries'
        ));
    }

    public function trigger(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);

        if (! $career) {
            return redirect()->route('careers.index')->with('error', 'Pilih target karier terlebih dahulu.');
        }

        $this->reassessmentService->createSnapshot($user, $career);

        return redirect()->route('reassessments.index')->with('success', 'Snapshot penilaian ulang baru berhasil disimpan secara permanen.');
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);

        if (! $career) {
            return redirect()->route('careers.index')->with('error', 'Pilih target karier terlebih dahulu.');
        }

        $gaps = $this->scoringService->calculateGap($user, $career);
        $summary = $this->scoringService->summarizeReadiness($gaps);
        $evidence = $user->evidence()->with('competencies', 'reviewer')->latest()->get();
        $reassessments = Reassessment::where('user_id', $user->id)
            ->where('career_id', $career->id)
            ->with('snapshots.competency')
            ->orderByDesc('created_at')
            ->take(2)
            ->get();

        return view('pages.reassessment.export', compact(
            'user',
            'career',
            'gaps',
            'summary',
            'evidence',
            'reassessments'
        ));
    }
}
