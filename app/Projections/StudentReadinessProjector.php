<?php

namespace App\Projections;

use App\Models\Career;
use App\Models\Reassessment;
use App\Models\StudentReadinessProjection;
use App\Models\User;
use App\Services\ScoringService;

class StudentReadinessProjector
{
    public function __construct(protected ScoringService $scoringService) {}

    public function rebuildForStudent(User $user, Career $career): StudentReadinessProjection
    {
        $gaps = $this->scoringService->calculateGap($user, $career);
        $summary = $this->scoringService->summarizeReadiness($gaps);

        $verifiedEvidenceCount = $user->evidence()->where('validation_status', 'verified')->count();
        $pendingEvidenceCount = $user->evidence()->where('validation_status', 'pending')->count();
        $needsRevisionCount = $user->evidence()->where('validation_status', 'needs_revision')->count();

        $activePlan = $user->developmentPlans()
            ->where('career_id', $career->id)
            ->where('status', 'active')
            ->with('activities')
            ->first();

        $planTotal = $activePlan ? $activePlan->activities->count() : 0;
        $planCompleted = $activePlan ? $activePlan->activities->where('status', 'completed')->count() : 0;

        $latestReassessment = Reassessment::where('user_id', $user->id)
            ->where('career_id', $career->id)
            ->with('diffs')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        $latestDelta = 0.0;
        if ($latestReassessment && $latestReassessment->diffs->isNotEmpty()) {
            $latestDelta = round((float) $latestReassessment->diffs->avg('delta_level'), 2);
        }

        $topGap = $summary['top_gap'];

        return StudentReadinessProjection::updateOrCreate(
            ['user_id' => $user->id, 'career_id' => $career->id],
            [
                'readiness_score' => $summary['readiness_score'],
                'weighted_current_avg' => $summary['weighted_current_avg'],
                'weighted_required_avg' => $summary['weighted_required_avg'],
                'total_competencies' => $summary['total_competencies'],
                'met_count' => $summary['met_count'],
                'verified_count' => $summary['verified_count'],
                'gap_count' => $summary['gap_count'],
                'top_gap_competency_id' => $topGap['competency_id'] ?? null,
                'top_gap_competency_name' => $topGap['name'] ?? null,
                'top_gap_value' => $topGap['gap'] ?? 0.0,
                'verified_evidence_count' => $verifiedEvidenceCount,
                'pending_evidence_count' => $pendingEvidenceCount,
                'needs_revision_count' => $needsRevisionCount,
                'active_plan_completed' => $planCompleted,
                'active_plan_total' => $planTotal,
                'latest_reassessment_id' => $latestReassessment?->id,
                'latest_delta' => $latestDelta,
                'rule_version' => ScoringService::RULE_VERSION,
                'rebuilt_at' => now(),
            ]
        );
    }
}
