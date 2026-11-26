<?php

namespace App\Http\Controllers;

use App\Models\IgdVisit;
use App\Models\InpatientBed;
use App\Models\InpatientRoom;

class InpatientAdministrationDashboardController extends Controller
{
    public function index()
    {
        $totalRooms = InpatientRoom::where('status', 'aktif')
            ->count();

        $availableBeds = InpatientBed::where('status', 'tersedia')
            ->whereHas('room', function ($query) {
                $query->where('status', 'aktif');
            })
            ->count();

        $igdReferrals = IgdVisit::where('disposition', 'rawat_inap')
            ->count();

        $latestReferrals = IgdVisit::with([
                'patient',
                'assignedDoctor',
            ])
            ->where('disposition', 'rawat_inap')
            ->latest('updated_at')
            ->limit(8)
            ->get();

        return view('administrasi_rawat_inap.dashboard', compact(
            'totalRooms',
            'availableBeds',
            'igdReferrals',
            'latestReferrals'
        ));
    }
}
