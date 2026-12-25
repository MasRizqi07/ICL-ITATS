<?php

namespace App\Http\Controllers;

use App\Services\ScoringService;
use App\Traits\ResolvesCareer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GapAnalysisController extends Controller
{
    use ResolvesCareer;

    public function __construct(protected ScoringService $scoringService) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $career = $this->getCurrentCareer($request);

        if (! $career) {
            return redirect()->route('careers.index')->with('error', 'Pilih target karier untuk melihat analisis skill gap.');
        }

        $gaps = $this->scoringService->calculateGap($user, $career);
        $summary = $this->scoringService->summarizeReadiness($gaps);

        return view('pages.gap.index', compact('career', 'gaps', 'summary'));
    }
}
