<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class RoleRedirectController extends Controller
{
    public function redirect(): RedirectResponse
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'administrasi') {
            return redirect()->route('administrasi.dashboard');
        }

        if ($user->role === 'perawat') {
            return redirect()->route('perawat.dashboard');
        }

        if ($user->role === 'farmasi') {
            return redirect()->route('farmasi.dashboard');
        }

        if ($user->role === 'dokter') {
            return match ($user->specialization) {
                'umum' => redirect()->route('dokter.umum.dashboard'),
                'anak' => redirect()->route('dokter.anak.dashboard'),
                'penyakit-dalam' => redirect()->route('dokter.penyakit-dalam.dashboard'),
                'bedah' => redirect()->route('dokter.bedah.dashboard'),
                'jantung' => redirect()->route('dokter.jantung.dashboard'),
                'mata' => redirect()->route('dokter.mata.dashboard'),
                'gigi' => redirect()->route('dokter.gigi.dashboard'),
                'kandungan' => redirect()->route('dokter.kandungan.dashboard'),

                default => abort(
                    403,
                    'Spesialisasi dokter belum ditentukan.'
                ),
            };
        }

        abort(403, 'Role tidak dikenali.');
    }
}