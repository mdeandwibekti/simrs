<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\NursingAssessment;
use App\Models\Examination;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Visit extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'registration_officer_id',
        'pharmacy_officer_id',
        'visit_date',
        'queue_number',
        'complaint',
        'status',
        'notes',
        'pharmacy_notes',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];

    /**
     * Pasien yang melakukan kunjungan.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Dokter yang menangani kunjungan.
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * Petugas administrasi yang membuat pendaftaran.
     */
    public function registrationOfficer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'registration_officer_id'
        );
    }

    /**
     * Petugas farmasi yang memproses/menyerahkan obat.
     */
    public function pharmacyOfficer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'pharmacy_officer_id'
        );
    }

    /**
     * Pemeriksaan awal / tanda vital oleh perawat.
     */
    public function nursingAssessment(): HasOne
    {
        return $this->hasOne(NursingAssessment::class, 'visit_id');
    }

    /**
     * Pemeriksaan medis & resep oleh dokter.
     */
    public function examination(): HasOne
    {
        return $this->hasOne(Examination::class, 'visit_id');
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