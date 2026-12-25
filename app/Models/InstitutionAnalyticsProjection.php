<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class InstitutionAnalyticsProjection extends Model
{
    use HasUuids;

    protected $fillable = [
        'program',
        'career_id',
        'students_count',
        'avg_readiness_score',
        'verified_evidence_total',
        'pending_evidence_total',
        'top_bottleneck_competency',
        'top_bottleneck_avg_gap',
        'rebuilt_at',
    ];

    protected function casts(): array
    {
        return [
            'avg_readiness_score' => 'float',
            'top_bottleneck_avg_gap' => 'float',
            'rebuilt_at' => 'datetime',
        ];
    }

    public function career()
    {
        return $this->belongsTo(Career::class, 'career_id');
    }
}
