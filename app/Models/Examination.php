<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Examination extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'visit_id',
        'examination_date',
        'examination_data',
        'diagnosis',
        'treatment',
        'prescription',
        'doctor_notes',
        'recommend_inpatient',
        'inpatient_recommendation_notes',
    ];

    protected $casts = [
        'examination_date' => 'date',
        'examination_data' => 'array',
        'recommend_inpatient' => 'boolean',

    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }
}
