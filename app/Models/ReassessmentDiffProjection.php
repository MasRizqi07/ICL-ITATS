<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ReassessmentDiffProjection extends Model
{
    use HasUuids;

    protected $fillable = [
        'reassessment_id',
        'previous_reassessment_id',
        'competency_id',
        'previous_level',
        'current_level',
        'delta_level',
        'previous_gap',
        'current_gap',
        'delta_gap',
        'previous_status',
        'current_status',
    ];

    protected function casts(): array
    {
        return [
            'previous_level' => 'float',
            'current_level' => 'float',
            'delta_level' => 'float',
            'previous_gap' => 'float',
            'current_gap' => 'float',
            'delta_gap' => 'float',
        ];
    }

    public function reassessment()
    {
        return $this->belongsTo(Reassessment::class, 'reassessment_id');
    }

    public function competency()
    {
        return $this->belongsTo(Competency::class, 'competency_id');
    }
}
