<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class NursingAssessment extends Model
{
    use HasFactory;

    protected $table = 'nursing_assessments';

    protected $fillable = [
        'visit_id',
        'patient_id',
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
        'notes',
    ];

    /**
     * Relasi ke kunjungan.
     */
    public function visit()
    {
        return $this->belongsTo(
            Visit::class,
            'visit_id'
        );
    }

    /**
     * Relasi ke pasien.
     */
    public function patient()
    {
        return $this->belongsTo(
            Patient::class,
            'patient_id'
        );
    }

    /**
     * Relasi ke perawat.
     */
    public function nurse()
    {
        return $this->belongsTo(
            User::class,
            'nurse_id'
        );
    }
}