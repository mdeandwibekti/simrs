<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InpatientAdmission extends Model
{
    protected $fillable = [
        'admission_number',
        'patient_id',
        'source_type',
        'source_id',
        'referral_facility',
        'referral_number',
        'referral_date',
        'referral_notes',
        'referral_verified_by',
        'referral_verified_at',
        'attending_doctor_id',
        'admitted_by',
        'room_id',
        'bed_id',
        'diagnosis',
        'admission_notes',
        'admitted_at',
        'discharged_at',
        'discharge_summary',
        'status',
    ];

    protected $casts = [
        'referral_date' => 'date',
        'referral_verified_at' => 'datetime',
        'admitted_at' => 'datetime',
        'discharged_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function attendingDoctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'attending_doctor_id');
    }

    public function admittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admitted_by');
    }

    public function referralVerifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referral_verified_by');
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(InpatientRoom::class, 'room_id');
    }

    public function bed(): BelongsTo
    {
        return $this->belongsTo(InpatientBed::class, 'bed_id');
    }
}
