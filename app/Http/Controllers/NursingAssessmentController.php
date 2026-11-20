<?php

namespace App\Http\Controllers;
use App\Models\NursingAssessment;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NursingAssessmentController extends Controller
{
    /**
     * Menampilkan form pemeriksaan awal perawat.
     */
    public function create(Visit $visit)
    {
        // Ambil data pasien, dokter, dan pemeriksaan perawat.
        $visit->load([
            'patient',
            'doctor',
            'nursingAssessment',
        ]);

        // Perawat hanya dapat memeriksa pasien yang masih menunggu
        // atau sudah dipanggil.
        if (!in_array($visit->status, [
            'menunggu',
            'dipanggil',
        ])) {
            return redirect()
                ->route('perawat.dashboard')
                ->with(
                    'error',
                    'Pasien tidak dapat diperiksa pada tahap ini.'
                );
        }

        return view(
            'perawat.nursing.create',
            compact('visit')
        );
    }

    /**
     * Menyimpan hasil pemeriksaan awal perawat.
     */
    public function store(Request $request, Visit $visit)
    {
        // Validasi data pemeriksaan awal.
        $validated = $request->validate([
            'blood_pressure' => [
                'nullable',
                'string',
                'max:20',
            ],

            'blood_sugar' => [
                'nullable',
                'numeric',
            ],

            'weight' => [
                'nullable',
                'numeric',
            ],

            'height' => [
                'nullable',
                'numeric',
            ],

            'temperature' => [
                'nullable',
                'numeric',
            ],

            'pulse' => [
                'nullable',
                'integer',
            ],

            'respiratory_rate' => [
                'nullable',
                'integer',
            ],

            'oxygen_saturation' => [
                'nullable',
                'numeric',
            ],

            'complaint' => [
                'nullable',
                'string',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        // Simpan asesmen dan ubah status kunjungan
        // dalam satu transaksi database.
        DB::transaction(function () use ($validated, $visit) {

            // Kunci data kunjungan selama proses penyimpanan.
            $lockedVisit = Visit::where('id', $visit->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan kunjungan masih berada pada tahap perawat.
            if (!in_array($lockedVisit->status, [
                'menunggu',
                'dipanggil',
            ])) {
                abort(
                    403,
                    'Kunjungan ini sudah tidak dapat diproses oleh perawat.'
                );
            }

            // Simpan atau perbarui pemeriksaan awal perawat.
            NursingAssessment::updateOrCreate(
                [
                    'visit_id' => $lockedVisit->id,
                ],
                [
                    'nurse_id' => auth()->id(),

                    'blood_pressure' =>
                        $validated['blood_pressure'] ?? null,

                    'blood_sugar' =>
                        $validated['blood_sugar'] ?? null,

                    'weight' =>
                        $validated['weight'] ?? null,

                    'height' =>
                        $validated['height'] ?? null,

                    'temperature' =>
                        $validated['temperature'] ?? null,

                    'pulse' =>
                        $validated['pulse'] ?? null,

                    'respiratory_rate' =>
                        $validated['respiratory_rate'] ?? null,

                    'oxygen_saturation' =>
                        $validated['oxygen_saturation'] ?? null,

                    'complaint' =>
                        $validated['complaint'] ?? null,

                    'notes' =>
                        $validated['notes'] ?? null,
                ]
            );

            // Teruskan pasien ke antrean dokter.
            $lockedVisit->update([
                'status' => 'menunggu dokter',
            ]);
        });

        // Kembali ke halaman perawat.
        return redirect()
            ->route('perawat.visits.index')
            ->with(
                'success',
                'Pemeriksaan awal berhasil disimpan dan pasien berhasil dikirim ke dokter.'
            );
    }
}
