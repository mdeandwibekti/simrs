<?php

namespace App\Http\Controllers;

use App\Models\InpatientAdmission;
use App\Models\InpatientBed;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InpatientDischargeController extends Controller
{
    /**
     * Daftar pasien yang menunggu konfirmasi kepulangan.
     */
    public function index()
    {
        $admissions = InpatientAdmission::with([
                'patient',
                'room',
                'bed',
                'attendingDoctor',
                'dischargeRequestedBy',
            ])
            ->where('status', 'menunggu_pulang')
            ->orderByDesc('discharge_requested_at')
            ->paginate(10);

        return view(
            'administrasi_rawat_inap.discharges.index',
            compact('admissions')
        );
    }

    /**
     * Konfirmasi kepulangan pasien dan bebaskan tempat tidur.
     */
    public function confirm(InpatientAdmission $admission)
    {
        DB::transaction(function () use ($admission) {
            $lockedAdmission = InpatientAdmission::whereKey($admission->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedAdmission->status !== 'menunggu_pulang') {
                throw ValidationException::withMessages([
                    'discharge' =>
                        'Pasien tidak sedang menunggu konfirmasi kepulangan.',
                ]);
            }

            if (!$lockedAdmission->bed_id) {
                throw ValidationException::withMessages([
                    'discharge' =>
                        'Tempat tidur pasien tidak ditemukan. Periksa data penempatan kamar terlebih dahulu.',
                ]);
            }

            $bed = InpatientBed::whereKey($lockedAdmission->bed_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                (int) $bed->room_id !== (int) $lockedAdmission->room_id
                || $bed->status !== 'terisi'
            ) {
                throw ValidationException::withMessages([
                    'discharge' =>
                        'Status tempat tidur tidak sesuai dengan data rawat inap. Konfirmasi dibatalkan.',
                ]);
            }

            // Bebaskan tempat tidur setelah konfirmasi administrasi.
            $bed->update([
                'status' => 'tersedia',
            ]);

            // Selesaikan proses rawat inap.
            $lockedAdmission->update([
                'status' => 'selesai',
                'discharged_at' => now(),
                'discharged_by' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('administrasi_rawat_inap.discharges.index')
            ->with(
                'success',
                'Kepulangan pasien berhasil dikonfirmasi dan tempat tidur telah tersedia kembali.'
            );
    }
}
