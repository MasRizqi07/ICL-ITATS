<?php

namespace App\Services;

use App\Models\Career;
use App\Models\CompetencySnapshot;
use App\Models\Reassessment;
use App\Models\User;
use App\Projections\InstitutionAnalyticsProjector;
use App\Projections\ReassessmentDiffProjector;
use App\Projections\StudentReadinessProjector;
use Illuminate\Support\Facades\DB;

class ReassessmentService
{
    public function __construct(
        protected ScoringService $scoringService,
        protected ReassessmentDiffProjector $diffProjector,
        protected StudentReadinessProjector $readinessProjector,
        protected InstitutionAnalyticsProjector $institutionProjector
    ) {}

    /**
     * Create an append-only reassessment snapshot and synchronize read-model projections atomically.
     */
    public function createSnapshot(User $user, Career $career): Reassessment
    {
        return DB::transaction(function () use ($user, $career) {
            $latestPrevious = Reassessment::where('user_id', $user->id)
                ->where('career_id', $career->id)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first();

            $reassessment = Reassessment::create([
                'user_id' => $user->id,
                'career_id' => $career->id,
                'previous_id' => $latestPrevious?->id,
                'rule_version' => ScoringService::RULE_VERSION,
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $gapResults = $this->scoringService->calculateGap($user, $career);

            foreach ($gapResults as $item) {
                CompetencySnapshot::create([
                    'reassessment_id' => $reassessment->id,
                    'competency_id' => $item['competency_id'],
                    'required_level' => $item['required_level'],
                    'current_level' => $item['current_level'],
                    'gap' => $item['gap'],
                    'status' => $item['status'],
                    'evidence_summary' => "{$item['verified_evidence_count']} terverifikasi, {$item['pending_evidence_count']} menunggu review.",
                    'explanation' => $item['explanation'],
                ]);
            }

            $this->diffProjector->project($reassessment);
            $this->readinessProjector->rebuildForStudent($user, $career);
            $this->institutionProjector->rebuildAll();

            return $reassessment;
        });
    }
}
