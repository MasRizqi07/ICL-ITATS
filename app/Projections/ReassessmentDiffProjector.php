<?php

namespace App\Projections;

use App\Models\Reassessment;
use App\Models\ReassessmentDiffProjection;

class ReassessmentDiffProjector
{
    public function project(Reassessment $reassessment): void
    {
        $reassessment->loadMissing('snapshots');
        $previous = $reassessment->previous_id
            ? Reassessment::with('snapshots')->find($reassessment->previous_id)
            : null;

        $previousByComp = $previous
            ? $previous->snapshots->keyBy('competency_id')
            : collect();

        foreach ($reassessment->snapshots as $snap) {
            $prevSnap = $previousByComp->get($snap->competency_id);
            $prevLevel = $prevSnap ? (float) $prevSnap->current_level : 0.0;
            $currLevel = (float) $snap->current_level;
            $prevGap = $prevSnap ? (float) $prevSnap->gap : (float) $snap->required_level;
            $currGap = (float) $snap->gap;

            ReassessmentDiffProjection::updateOrCreate(
                [
                    'reassessment_id' => $reassessment->id,
                    'competency_id' => $snap->competency_id,
                ],
                [
                    'previous_reassessment_id' => $previous?->id,
                    'previous_level' => $prevLevel,
                    'current_level' => $currLevel,
                    'delta_level' => round($currLevel - $prevLevel, 2),
                    'previous_gap' => $prevGap,
                    'current_gap' => $currGap,
                    'delta_gap' => round($currGap - $prevGap, 2),
                    'previous_status' => $prevSnap?->status,
                    'current_status' => $snap->status,
                ]
            );
        }
    }
}
