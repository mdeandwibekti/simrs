<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InpatientNursingAssessment extends Model
{
    protected $fillable = [
        'inpatient_admission_id',
        'nurse_id',
        'blood_pressure',
        'blood_sugar',
        'weight',
        'height',
        'temperature',
        'pulse',
        'respiratory_rate',
        'oxygen_saturation',
        'complaint',
        'nursing_assessment',
        'notes',
    ];

    public function admission(): BelongsTo
    {
        return $this->belongsTo(
            InpatientAdmission::class,
            'inpatient_admission_id'
        );
    }

    public function nurse(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nurse_id');
    }
}
