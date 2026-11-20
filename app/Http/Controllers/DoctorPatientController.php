<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\Request;

class DoctorPatientController extends Controller
{
    /**
     * Menampilkan pasien yang masih perlu diperiksa dokter (sudah melalui asesmen perawat).
     */
    public function index()
    {
        $doctor = auth()->user();

        $visits = Visit::with([
                'patient',
                'nursingAssessment',
            ])
            ->where('doctor_id', $doctor->id)
            ->whereIn('status', [
                'menunggu dokter',
                'diperiksa dokter',
            ])
            ->latest('visit_date')
            ->latest('id')
            ->get();

        return view('dokter.patients.index', compact(
            'visits',
            'doctor'
        ));
    }

    /**
     * Menampilkan detail pasien.
     */
    public function show(Patient $patient)
    {
        $doctor = auth()->user();

        $visit = Visit::with([
                'patient',
                'doctor',
                'nursingAssessment.nurse',
                'examination',
                'pharmacyOfficer',
            ])
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->latest('visit_date')
            ->latest('id')
            ->first();

        if (!$visit) {
            return redirect()
                ->route('dokter.patients.index')
                ->with(
                    'error',
                    'Kunjungan pasien tidak ditemukan atau belum ditugaskan kepada dokter ini.'
                );
        }

        return view('dokter.patients.show', compact(
            'patient',
            'visit',
            'doctor'
        ));
    }

    public function results()
    {
        $doctor = auth()->user();

        $visits = Visit::with([
                'patient',
                'doctor',
                'examination',
                'pharmacyOfficer',
            ])
            ->where('doctor_id', $doctor->id)
            ->whereIn('status', [
                'menunggu farmasi',
                'obat diproses',
                'selesai',
            ])
            ->latest('visit_date')
            ->latest('id')
            ->get();

        return view('dokter.patients.results', compact(
            'visits',
            'doctor'
        ));
    }
}