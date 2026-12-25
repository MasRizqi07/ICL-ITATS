<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ScoringService;

class PublicPortfolioController extends Controller
{
    public function __construct(protected ScoringService $scoringService) {}

    public function show(string $slug)
    {
        $student = User::where('public_portfolio_slug', $slug)
            ->where('public_portfolio_enabled', true)
            ->with('targetCareer.competencies')
            ->firstOrFail();

        $career = $student->targetCareer;
        $gaps = $career ? $this->scoringService->calculateGap($student, $career) : [];
        $summary = $this->scoringService->summarizeReadiness($gaps);
        $verifiedEvidence = $student->evidence()
            ->where('validation_status', 'verified')
            ->with('competencies', 'reviewer')
            ->latest()
            ->get();

        return view('pages.profile.public', compact('student', 'career', 'gaps', 'summary', 'verifiedEvidence'));
    }
}
