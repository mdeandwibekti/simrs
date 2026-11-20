<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Patient;
use App\Models\Visit;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // ==========================================
        // DATA USER
        // ==========================================

        $totalDoctors = User::where('role', 'dokter')->count();

        $totalNurses = User::where('role', 'perawat')->count();

        $totalAdministrations = User::where('role', 'administrasi')->count();

        $totalPharmacy = User::where('role', 'farmasi')->count();


        // ==========================================
        // DATA PASIEN & KUNJUNGAN
        // ==========================================

        $totalPatients = Patient::count();

        $totalVisits = Visit::count();


        // ==========================================
        // STATUS KUNJUNGAN
        // ==========================================

        $waitingNurse = Visit::whereIn('status', [
            'menunggu',
            'diperiksa perawat',
        ])->count();

        $waitingDoctor = Visit::whereIn('status', [
            'menunggu dokter',
            'diperiksa dokter',
        ])->count();

        $waitingPharmacy = Visit::whereIn('status', [
            'menunggu farmasi',
            'obat diproses',
        ])->count();

        $completedVisits = Visit::where('status', 'selesai')->count();


        // ==========================================
        // DATA DOKTER
        // ==========================================

        $doctors = User::where('role', 'dokter')
            ->orderBy('name')
            ->get();


        // ==========================================
        // DATA PERAWAT
        // ==========================================

        $nurses = User::where('role', 'perawat')
            ->orderBy('name')
            ->get();


        // ==========================================
        // DATA ADMINISTRASI
        // ==========================================

        $administrations = User::where('role', 'administrasi')
            ->orderBy('name')
            ->get();


        // ==========================================
        // DATA FARMASI
        // ==========================================

        $pharmacies = User::where('role', 'farmasi')
            ->orderBy('name')
            ->get();


        // ==========================================
        // DATA PASIEN
        // ==========================================

        $patients = Patient::with('doctor')
            ->latest('id')
            ->get();


        // ==========================================
        // SEMUA KUNJUNGAN
        // ==========================================

        $visits = Visit::with([
            'patient',
            'doctor',
            'nursingAssessment',
            'examination',
            'pharmacyOfficer',
        ])
        ->latest('visit_date')
        ->latest('id')
        ->get();


        // ==========================================
        // KUNJUNGAN TERBARU
        // ==========================================

        $recentVisits = Visit::with([
            'patient',
            'doctor',
            'nursingAssessment',
            'examination',
            'pharmacyOfficer',
        ])
        ->latest('visit_date')
        ->latest('id')
        ->take(10)
        ->get();


        // ==========================================
        // SEMUA USER UNTUK FITUR IMPERSONASI ADMIN
        // ==========================================

        $availableUsers = User::whereIn('role', [
            'administrasi',
            'dokter',
            'perawat',
            'farmasi',
            'kasir',
        ])
            ->orderBy('role')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'email',
                'role',
                'specialization',
            ]);


        // ==========================================
        // KIRIM KE DASHBOARD ADMIN
        // ==========================================

        return view('admin.dashboard', compact(
            'totalDoctors',
            'totalNurses',
            'totalAdministrations',
            'totalPharmacy',

            'totalPatients',
            'totalVisits',

            'waitingNurse',
            'waitingDoctor',
            'waitingPharmacy',
            'completedVisits',

            'doctors',
            'nurses',
            'administrations',
            'pharmacies',

            'patients',
            'visits',
            'recentVisits',
            'availableUsers'
        ));
    }
}