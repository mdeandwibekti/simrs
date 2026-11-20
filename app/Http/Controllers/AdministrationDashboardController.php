<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\Request;

class AdministrationDashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $totalPatients = Patient::count();
        $todayVisitsCount = Visit::whereDate('visit_date', $today)->count();
        $waitingNurseCount = Visit::whereDate('visit_date', $today)
            ->where('status', 'menunggu')
            ->count();
        $inServiceCount = Visit::whereDate('visit_date', $today)
            ->whereIn('status', [
                'diperiksa perawat',
                'menunggu dokter',
                'diperiksa dokter',
            ])
            ->count();
        $pharmacyCount = Visit::whereDate('visit_date', $today)
            ->whereIn('status', [
                'menunggu farmasi',
                'obat diproses',
            ])
            ->count();
        $completedVisitsCount = Visit::whereDate('visit_date', $today)
            ->where('status', 'selesai')
            ->count();

        $recentVisits = Visit::with(['patient', 'doctor'])
            ->whereDate('visit_date', $today)
            ->latest('id')
            ->take(10)
            ->get();

        return view('administrasi.dashboard', compact(
            'totalPatients',
            'todayVisitsCount',
            'waitingNurseCount',
            'inServiceCount',
            'pharmacyCount',
            'completedVisitsCount',
            'recentVisits'
        ));
    }
}