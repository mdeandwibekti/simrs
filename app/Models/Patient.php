<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Examination;
use App\Models\Visit;
use App\Models\MedicalRecord;

class Patient extends Model
{
    protected $fillable = [
        'doctor_id',
        'nik',
        'name',
        'birth_date',
        'gender',
        'address',
        'phone',
        'blood_type',
        'allergies',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function examinations(): HasMany
    {
        return $this->hasMany(Examination::class);
    }

     public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }
}