<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InpatientDoctorVisit extends Model
{
    protected $fillable = [
        'inpatient_admission_id',
        'doctor_id',
        'visited_at',
        'subjective',
        'objective',
        'medical_assessment',
        'diagnosis',
        'medical_instructions',
        'treatment_plan',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'visited_at' => 'datetime',
        ];
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(
            InpatientAdmission::class,
            'inpatient_admission_id'
        );
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}