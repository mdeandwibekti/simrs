<?php

namespace App\Http\Controllers;

use App\Models\Patient;

class AdminMedicalRecordController extends Controller
{
    /**
     * Menampilkan daftar pasien yang memiliki riwayat kunjungan.
     */
    public function index()
    {
        $patients = Patient::withCount('visits')
            ->has('visits')
            ->latest('id')
            ->get();

        return view(
            'admin.medical-records.index',
            compact('patients')
        );
    }

    /**
     * Menampilkan seluruh riwayat pelayanan seorang pasien.
     */
    public function show(Patient $patient)
    {
        $patient->load([
            'visits' => function ($query) {

                $query->with([
                    'doctor',
                    'nursingAssessment',
                    'examination',
                    'pharmacyOfficer',
                ])
                ->latest('visit_date')
                ->latest('id');

            }
        ]);

        return view(
            'admin.medical-records.show',
            compact('patient')
        );
    }
}