<?php

namespace App\Http\Controllers;

use App\Models\Examination;
use App\Models\IgdVisit;
use App\Models\InpatientAdmission;
use App\Models\InpatientBed;
use App\Models\InpatientRoom;

class InpatientAdministrationDashboardController extends Controller
{
    public function index()
    {
        // Ringkasan kamar dan tempat tidur
        $totalRooms = InpatientRoom::where('status', 'aktif')->count();

        $availableBeds = InpatientBed::where('status', 'tersedia')
            ->whereHas('room', function ($query) {
                $query->where('status', 'aktif');
            })
            ->count();

        // Sumber IGD yang sudah pernah dibuatkan penerimaan
        $admittedIgdIds = InpatientAdmission::where('source_type', 'igd')
            ->pluck('source_id')
            ->filter()
            ->all();

        // Sumber rawat jalan yang sudah pernah dibuatkan penerimaan
        $admittedOutpatientIds = InpatientAdmission::where('source_type', 'rawat_jalan')
            ->pluck('source_id')
            ->filter()
            ->all();

        // Antrean rekomendasi dari IGD
        $igdQuery = IgdVisit::with([
                'patient',
                'assignedDoctor',
            ])
            ->where('disposition', 'rawat_inap')
            ->whereNotIn('id', $admittedIgdIds);

        $igdReferrals = (clone $igdQuery)->count();

        $latestReferrals = (clone $igdQuery)
            ->latest('updated_at')
            ->limit(10)
            ->get();

        // Antrean rekomendasi dari rawat jalan
        $outpatientQuery = Examination::with([
                'patient',
                'doctor',
                'visit',
            ])
            ->where('recommend_inpatient', true)
            ->whereNotIn('id', $admittedOutpatientIds);

        $outpatientReferrals = (clone $outpatientQuery)->count();

        $latestOutpatientReferrals = (clone $outpatientQuery)
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Penerimaan yang masih membutuhkan proses
        $pendingAdmissions = InpatientAdmission::whereIn('status', [
            'menunggu_verifikasi',
            'menunggu_kamar',
        ])->count();

        // Pengajuan kepulangan yang menunggu konfirmasi administrasi
        $pendingDischarges = InpatientAdmission::where(
            'status',
            'menunggu_pulang'
        )->count();

        return view('administrasi_rawat_inap.dashboard', compact(
            'totalRooms',
            'availableBeds',
            'igdReferrals',
            'latestReferrals',
            'outpatientReferrals',
            'latestOutpatientReferrals',
            'pendingAdmissions',
            'pendingDischarges'
        ));
    }
}
