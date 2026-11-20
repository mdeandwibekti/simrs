<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalRecord extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'examination_date',
        'chief_complaint',
        'medical_history',
        'temperature',
        'blood_pressure',
        'weight',
        'height',
        'physical_examination',
        'diagnosis',
        'treatment',
        'doctor_notes',
    ];

    protected $casts = [
        'examination_date' => 'date',
        'temperature' => 'decimal:1',
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}