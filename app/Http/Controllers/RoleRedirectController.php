<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class RoleRedirectController extends Controller
{
    public function redirect(): RedirectResponse
    {
        $user = auth()->user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),

            'administrasi' => redirect()->route('administrasi.dashboard'),

            'administrasi_rawat_inap' => redirect()->route('administrasi_rawat_inap.dashboard'),

            'dokter_rawat_inap' => redirect()->route('dokter_rawat_inap.dashboard'),

            'perawat' => redirect()->route('perawat.dashboard'),

            'perawat_rawat_inap' => redirect()->route('perawat_rawat_inap.dashboard'),

            'perawat_igd' => redirect()->route('perawat_igd.dashboard'),

            'dokter_igd' => redirect()->route('dokter_igd.dashboard'),

            'farmasi' => redirect()->route('farmasi.dashboard'),

            'kasir' => redirect()->route('kasir.dashboard'),

            'dokter' => match ($user->specialization) {
                'umum' => redirect()->route('dokter.umum.dashboard'),
                'anak' => redirect()->route('dokter.anak.dashboard'),
                'penyakit-dalam' => redirect()->route('dokter.penyakit-dalam.dashboard'),
                'bedah' => redirect()->route('dokter.bedah.dashboard'),
                'jantung' => redirect()->route('dokter.jantung.dashboard'),
                'mata' => redirect()->route('dokter.mata.dashboard'),
                'gigi' => redirect()->route('dokter.gigi.dashboard'),
                'kandungan' => redirect()->route('dokter.kandungan.dashboard'),
                default => abort(403, 'Spesialisasi dokter belum ditentukan.'),
            },

            default => abort(403, 'Role tidak dikenali.'),
        };
    }
}
