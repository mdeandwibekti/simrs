<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class IgdVisit extends Model
{
    protected $fillable = [
        'visit_number',
        'patient_id',
        'registered_by',
        'assigned_doctor_id',
        'examined_by',
        'examined_at',
        'arrival_at',
        'triage_level',
        'chief_complaint',
        'status',
        'disposition',
        'notes',
        'doctor_assessment',
        'diagnosis',
        'doctor_notes',
    ];

    protected $casts = [
        'arrival_at' => 'datetime',
        'examined_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function assignedDoctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_doctor_id');
    }

    public function examinedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'examined_by');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(IgdAssessment::class);
    }

    public function latestAssessment(): HasOne
    {
        return $this->hasOne(IgdAssessment::class)
            ->latestOfMany('assessed_at');
    }

    public function treatments(): HasMany
    {
        return $this->hasMany(IgdTreatment::class);
    }
}
