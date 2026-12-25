<?php

namespace App\Console\Commands;

use App\Models\Reassessment;
use App\Projections\InstitutionAnalyticsProjector;
use App\Projections\ReassessmentDiffProjector;
use Illuminate\Console\Command;

class RebuildProjectionsCommand extends Command
{
    protected $signature = 'icl:rebuild-projections';

    protected $description = 'Rebuild student readiness, reassessment diff, and institution analytics read-model projections.';

    public function handle(
        ReassessmentDiffProjector $diffProjector,
        InstitutionAnalyticsProjector $institutionProjector
    ): int {
        $reassessments = Reassessment::orderBy('created_at')->orderBy('id')->get();
        foreach ($reassessments as $reassessment) {
            $diffProjector->project($reassessment);
        }

        $institutionProjector->rebuildAll();

        $this->info("Rebuilt projections for {$reassessments->count()} reassessment snapshots and institutional cohorts.");

        return self::SUCCESS;
    }
}
