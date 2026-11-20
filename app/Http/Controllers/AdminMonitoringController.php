<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Patient;
use App\Models\Visit;
use App\Models\NursingAssessment;
use App\Models\Examination;
use Illuminate\Http\Request;

class AdminMonitoringController extends Controller
{
    /**
     * ============================================================
     * DASHBOARD MONITORING ADMIN
     * ============================================================
     */
    public function dashboard()
    {
        /*
        |--------------------------------------------------------------------------
        | JUMLAH USER BERDASARKAN ROLE
        |--------------------------------------------------------------------------
        */

        $totalDoctors = User::where('role', 'dokter')->count();

        $totalNurses = User::where('role', 'perawat')->count();

        $totalAdministrations = User::where('role', 'administrasi')->count();

        $totalPharmacies = User::where('role', 'farmasi')->count();


        /*
        |--------------------------------------------------------------------------
        | DATA PASIEN DAN KUNJUNGAN
        |--------------------------------------------------------------------------
        */

        $totalPatients = Patient::count();

        $totalVisits = Visit::count();


        /*
        |--------------------------------------------------------------------------
        | STATISTIK STATUS KUNJUNGAN
        |--------------------------------------------------------------------------
        */

        $waitingNurse = Visit::whereIn('status', [
            'menunggu',
            'diperiksa perawat',
        ])->count();

        $waitingDoctor = Visit::whereIn('status', [
            'menunggu dokter',
            'diperiksa dokter',
        ])->count();

        $waitingPharmacy = Visit::where('status', 'menunggu farmasi')
            ->count();

        $processingMedicine = Visit::where('status', 'obat diproses')
            ->count();

        $completedVisits = Visit::where('status', 'selesai')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | JUMLAH PEMERIKSAAN
        |--------------------------------------------------------------------------
        */

        $totalNursingAssessments = NursingAssessment::count();

        $totalExaminations = Examination::count();


        /*
        |--------------------------------------------------------------------------
        | KUNJUNGAN TERBARU
        |--------------------------------------------------------------------------
        */

        $recentVisits = Visit::with([
            'patient',
            'doctor',
            'nursingAssessment',
            'examination',
        ])
            ->latest('visit_date')
            ->latest('id')
            ->take(10)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | DOKTER
        |--------------------------------------------------------------------------
        */

        $doctors = User::where('role', 'dokter')
            ->orderBy('name')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | PERAWAT
        |--------------------------------------------------------------------------
        */

        $nurses = User::where('role', 'perawat')
            ->orderBy('name')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | ADMINISTRASI
        |--------------------------------------------------------------------------
        */

        $administrations = User::where('role', 'administrasi')
            ->orderBy('name')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | FARMASI
        |--------------------------------------------------------------------------
        */

        $pharmacies = User::where('role', 'farmasi')
            ->orderBy('name')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | PASIEN TERBARU
        |--------------------------------------------------------------------------
        */

        $patients = Patient::latest('id')
            ->take(10)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | KIRIM KE VIEW
        |--------------------------------------------------------------------------
        */

        return view('admin.monitoring.dashboard', compact(
            'totalDoctors',
            'totalNurses',
            'totalAdministrations',
            'totalPharmacies',

            'totalPatients',
            'totalVisits',

            'waitingNurse',
            'waitingDoctor',
            'waitingPharmacy',
            'processingMedicine',
            'completedVisits',

            'totalNursingAssessments',
            'totalExaminations',

            'recentVisits',

            'doctors',
            'nurses',
            'administrations',
            'pharmacies',

            'patients'
        ));
    }


    /**
     * ============================================================
     * DATA DOKTER
     * ============================================================
     */
    public function doctors()
    {
        $doctors = User::where('role', 'dokter')
            ->orderBy('name')
            ->get();

        return view('admin.monitoring.doctors', compact('doctors'));
    }


    /**
     * ============================================================
     * DATA PERAWAT
     * ============================================================
     */
    public function nurses()
    {
        $nurses = User::where('role', 'perawat')
            ->orderBy('name')
            ->get();

        return view('admin.monitoring.nurses', compact('nurses'));
    }


    /**
     * ============================================================
     * DATA ADMINISTRASI
     * ============================================================
     */
    public function administrations()
    {
        $administrations = User::where('role', 'administrasi')
            ->orderBy('name')
            ->get();

        return view(
            'admin.monitoring.administrations',
            compact('administrations')
        );
    }


    /**
     * ============================================================
     * DATA FARMASI
     * ============================================================
     */
    public function pharmacies()
    {
        $pharmacies = User::where('role', 'farmasi')
            ->orderBy('name')
            ->get();

        return view(
            'admin.monitoring.pharmacies',
            compact('pharmacies')
        );
    }


    /**
     * ============================================================
     * DATA PASIEN
     * ============================================================
     */
    public function patients()
    {
        $patients = Patient::latest('id')->get();

        return view(
            'admin.monitoring.patients',
            compact('patients')
        );
    }


    /**
     * ============================================================
     * DATA KUNJUNGAN
     * ============================================================
     */
    public function visits()
    {
        $visits = Visit::with([
            'patient',
            'doctor',
            'nursingAssessment',
            'examination',
        ])
            ->latest('visit_date')
            ->latest('id')
            ->get();

        return view(
            'admin.monitoring.visits',
            compact('visits')
        );
    }
}