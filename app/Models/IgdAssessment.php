<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IgdAssessment extends Model
{
    protected $fillable = [
        'igd_visit_id',
        'assessed_by',
        'assessed_at',
        'triage_level',
        'chief_complaint',
        'airway',
        'breathing',
        'circulation',
        'consciousness',
        'blood_pressure',
        'pulse',
        'respiratory_rate',
        'temperature',
        'oxygen_saturation',
        'pain_scale',
        'notes',
    ];

    protected $casts = [
        'assessed_at' => 'datetime',
        'temperature' => 'decimal:1',
        'oxygen_saturation' => 'decimal:2',
    ];

    public function igdVisit(): BelongsTo
    {
        return $this->belongsTo(IgdVisit::class);
    }

    public function assessedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }
}
