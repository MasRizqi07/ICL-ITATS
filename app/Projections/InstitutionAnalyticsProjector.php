<?php

namespace App\Projections;

use App\Models\Career;
use App\Models\InstitutionAnalyticsProjection;
use App\Models\StudentReadinessProjection;
use App\Models\User;

class InstitutionAnalyticsProjector
{
    public function __construct(protected StudentReadinessProjector $studentProjector) {}

    public function rebuildAll(): void
    {
        $students = User::where('role', 'student')->whereNotNull('target_career_id')->get();
        $careers = Career::where('status', 'published')->get()->keyBy('id');

        foreach ($students as $student) {
            $career = $careers->get($student->target_career_id);
            if ($career) {
                $this->studentProjector->rebuildForStudent($student, $career);
            }
        }

        $projections = StudentReadinessProjection::with('user', 'career')->get();
        $grouped = $projections->groupBy(function (StudentReadinessProjection $p): string {
            $program = $p->user?->program ?: 'Belum Ditentukan';

            return $program.'|'.$p->career_id;
        });

        InstitutionAnalyticsProjection::query()->delete();

        foreach ($grouped as $rows) {
            $first = $rows->first();
            $program = $first->user?->program ?: 'Belum Ditentukan';

            $bottleneck = $rows
                ->filter(fn (StudentReadinessProjection $r) => $r->top_gap_competency_name !== null && $r->top_gap_value > 0)
                ->groupBy('top_gap_competency_name')
                ->map(fn ($group) => round((float) $group->avg('top_gap_value'), 2))
                ->sortDesc();

            InstitutionAnalyticsProjection::create([
                'program' => $program,
                'career_id' => $first->career_id,
                'students_count' => $rows->count(),
                'avg_readiness_score' => round((float) $rows->avg('readiness_score'), 2),
                'verified_evidence_total' => (int) $rows->sum('verified_evidence_count'),
                'pending_evidence_total' => (int) $rows->sum('pending_evidence_count'),
                'top_bottleneck_competency' => $bottleneck->keys()->first(),
                'top_bottleneck_avg_gap' => (float) ($bottleneck->first() ?? 0.0),
                'rebuilt_at' => now(),
            ]);
        }
    }
}
