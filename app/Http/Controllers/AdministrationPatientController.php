<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class AdministrationPatientController extends Controller
{
    /**
     * Menampilkan daftar master data pasien untuk administrasi.
     */
    public function index(Request $request)
    {
        $query = Patient::with(['visits' => function ($q) {
            $q->latest('visit_date')->latest('id');
        }]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $patients = $query->latest('id')->paginate(15);

        return view('administrasi.patients.index', compact('patients'));
    }

    /**
     * Menampilkan detail pasien dan seluruh riwayat kunjungannya.
     */
    public function show(Patient $patient)
    {
        $patient->load([
            'visits.doctor',
            'visits.nursingAssessment',
            'visits.examination',
            'visits.pharmacyOfficer',
        ]);

        return view('administrasi.patients.show', compact('patient'));
    }
}