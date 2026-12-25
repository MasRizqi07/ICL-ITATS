<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class StudentReadinessProjection extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'career_id',
        'readiness_score',
        'weighted_current_avg',
        'weighted_required_avg',
        'total_competencies',
        'met_count',
        'verified_count',
        'gap_count',
        'top_gap_competency_id',
        'top_gap_competency_name',
        'top_gap_value',
        'verified_evidence_count',
        'pending_evidence_count',
        'needs_revision_count',
        'active_plan_completed',
        'active_plan_total',
        'latest_reassessment_id',
        'latest_delta',
        'rule_version',
        'rebuilt_at',
    ];

    protected function casts(): array
    {
        return [
            'readiness_score' => 'float',
            'weighted_current_avg' => 'float',
            'weighted_required_avg' => 'float',
            'top_gap_value' => 'float',
            'latest_delta' => 'float',
            'rebuilt_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function career()
    {
        return $this->belongsTo(Career::class, 'career_id');
    }

    public function topGapCompetency()
    {
        return $this->belongsTo(Competency::class, 'top_gap_competency_id');
    }

    public function latestReassessment()
    {
        return $this->belongsTo(Reassessment::class, 'latest_reassessment_id');
    }
}
