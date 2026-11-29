<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InpatientNursingNote extends Model
{
    protected $fillable = [
        'inpatient_admission_id',
        'nurse_id',
        'recorded_at',
        'subjective',
        'objective',
        'assessment',
        'plan',
        'intervention',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'recorded_at' => 'datetime',
        ];
    }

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
