<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    /**
     * Admin masuk menggunakan akun user yang dipilih.
     */
    public function start(Request $request, User $user)
    {
        $guard = Auth::guard('web');
        $admin = $guard->user();

        abort_unless($admin && $admin->role === 'admin', 403);
        abort_if($request->session()->has('impersonator_id'), 403);
        abort_if($user->role === 'admin', 403);

        $destination = match ($user->role) {
            'administrasi' => route('administrasi.dashboard'),
            'perawat' => route('perawat.dashboard'),
            'farmasi' => route('farmasi.dashboard'),
            'kasir' => route('kasir.dashboard'),

            'dokter' => match ($user->specialization) {
                'umum' => route('dokter.umum.dashboard'),
                'anak' => route('dokter.anak.dashboard'),
                'penyakit-dalam' => route('dokter.penyakit-dalam.dashboard'),
                'bedah' => route('dokter.bedah.dashboard'),
                'jantung' => route('dokter.jantung.dashboard'),
                'mata' => route('dokter.mata.dashboard'),
                'gigi' => route('dokter.gigi.dashboard'),
                'kandungan' => route('dokter.kandungan.dashboard'),
                default => null,
            },

            default => null,
        };

        if (!$destination) {
            return redirect()
                ->route('admin.dashboard')
                ->with('error', 'Role atau spesialisasi belum didukung.');
        }

        $request->session()->put('impersonator_id', $admin->id);

        $guard->login($user);
        $request->session()->regenerate();

        return redirect($destination)
            ->with('success', 'Anda sedang masuk sebagai ' . $user->name);
    }

    public function stop(Request $request)
    {
        $adminId = $request->session()->get('impersonator_id');

        abort_unless($adminId, 403, 'Sesi admin tidak ditemukan.');

        $admin = User::find($adminId);

        abort_unless($admin && $admin->role === 'admin', 403);

        $guard = Auth::guard('web');

        // Pulihkan identitas admin.
        $guard->login($admin);

        // Hapus penanda impersonasi.
        $request->session()->forget('impersonator_id');

        // Perbarui ID session.
        $request->session()->regenerate();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Berhasil kembali ke akun Administrator.');
    }
}
