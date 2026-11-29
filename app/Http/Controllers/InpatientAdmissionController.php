<?php

namespace App\Http\Controllers;

use App\Models\Examination;
use App\Models\IgdVisit;
use App\Models\InpatientAdmission;
use App\Models\InpatientBed;
use App\Models\InpatientRoom;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InpatientAdmissionController extends Controller
{
    /**
     * Menampilkan daftar pasien yang dapat diterima.
     */
    public function index()
    {
        $admittedIgdIds = InpatientAdmission::where('source_type', 'igd')
            ->pluck('source_id')
            ->filter()
            ->all();

        $admittedOutpatientIds = InpatientAdmission::where('source_type', 'rawat_jalan')
            ->pluck('source_id')
            ->filter()
            ->all();

        $igdReferrals = IgdVisit::with(['patient', 'assignedDoctor'])
            ->where('disposition', 'rawat_inap')
            ->whereNotIn('id', $admittedIgdIds)
            ->latest('updated_at')
            ->get();

        $outpatientReferrals = Examination::with(['patient', 'doctor', 'visit'])
            ->where('recommend_inpatient', true)
            ->whereNotIn('id', $admittedOutpatientIds)
            ->latest('created_at')
            ->get();

        return view('administrasi_rawat_inap.admissions.index', compact(
            'igdReferrals',
            'outpatientReferrals'
        ));
    }

    /**
     * Form penempatan kamar dan tempat tidur.
     */
    public function create(string $sourceType, int $sourceId)
    {
        [$patient, $doctor, $diagnosis, $source] =
            $this->getReferralSource($sourceType, $sourceId);

        $alreadyAdmitted = InpatientAdmission::where('source_type', $sourceType)
            ->where('source_id', $sourceId)
            ->exists();

        if ($alreadyAdmitted) {
            return redirect()
                ->route('administrasi_rawat_inap.admissions.index')
                ->with('error', 'Rekomendasi ini sudah diproses menjadi penerimaan rawat inap.');
        }

        $activeAdmission = InpatientAdmission::where('patient_id', $patient->id)
            ->whereIn('status', ['menunggu_verifikasi', 'menunggu_kamar', 'dirawat'])
            ->exists();

        if ($activeAdmission) {
            return redirect()
                ->route('administrasi_rawat_inap.admissions.index')
                ->with('error', 'Pasien masih memiliki proses atau perawatan rawat inap aktif.');
        }
        
        $inpatientDoctors = User::where('role', 'dokter_rawat_inap')
        ->orderBy('name')
        ->get();

        $beds = InpatientBed::with('room')
            ->where('status', 'tersedia')
            ->whereHas('room', function ($query) {
                $query->where('status', 'aktif');
            })
            ->orderBy('room_id')
            ->orderBy('bed_number')
            ->get();

        return view('administrasi_rawat_inap.admissions.create', compact(
            'sourceType',
            'sourceId',
            'patient',
            'doctor',
            'diagnosis',
            'source',
            'beds',
            'inpatientDoctors'
        ));
    }

    /**
     * Menyimpan penerimaan dan mengunci tempat tidur yang dipilih.
     */
    public function store(Request $request, string $sourceType, int $sourceId)
    {
        $validated = $request->validate([
            'bed_id' => ['required', 'integer', 'exists:inpatient_beds,id'],
            'attending_doctor_id' => [
                'required',
                'integer',
                \Illuminate\Validation\Rule::exists('users', 'id')
                    ->where(function ($query) {
                        $query->where('role', 'dokter_rawat_inap');
                    }),
            ],
            'admission_notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'bed_id.required' => 'Silakan pilih tempat tidur.',
            'bed_id.exists' => 'Tempat tidur yang dipilih tidak ditemukan.',
            'attending_doctor_id.required' => 'Dokter penanggung jawab rawat inap wajib dipilih.',
            'attending_doctor_id.exists' => 'Dokter yang dipilih bukan dokter rawat inap yang terdaftar.',
        ]);

        try {
            DB::transaction(function () use (
                $validated,
                $sourceType,
                $sourceId
            ) {
                // Kunci sumber rekomendasi agar tidak diproses bersamaan.
                [$patient, $doctor, $diagnosis, $source] =
                    $this->getReferralSource($sourceType, $sourceId, true);

                $alreadyAdmitted = InpatientAdmission::where(
                    'source_type',
                    $sourceType
                )->where('source_id', $sourceId)->exists();

                if ($alreadyAdmitted) {
                    throw ValidationException::withMessages([
                        'bed_id' => 'Rekomendasi ini sudah pernah diproses.',
                    ]);
                }

                $patient = Patient::whereKey($patient->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Periksa kembali apakah pasien masih memiliki rawat inap aktif.
                $activeAdmission = InpatientAdmission::where('patient_id', $patient->id)
                    ->whereIn('status', [
                        'menunggu_verifikasi',
                        'menunggu_kamar',
                        'dirawat',
                    ])
                    ->exists();

                if ($activeAdmission) {
                    throw ValidationException::withMessages([
                        'bed_id' => 'Pasien sudah memiliki rawat inap aktif dan tidak dapat diterima kembali.',
                    ]);
                }

                // Kunci tempat tidur agar tidak dipilih oleh petugas lain.
                $bed = InpatientBed::whereKey($validated['bed_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($bed->status !== 'tersedia') {
                    throw ValidationException::withMessages([
                        'bed_id' => 'Tempat tidur sudah tidak tersedia. Silakan pilih tempat tidur lain.',
                    ]);
                }

                $room = InpatientRoom::whereKey($bed->room_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($room->status !== 'aktif') {
                    throw ValidationException::withMessages([
                        'bed_id' => 'Kamar yang dipilih sedang tidak aktif.',
                    ]);
                }

                $admissionNumber = 'RI-' . now()->format('Ymd') . '-' .
                    Str::upper(Str::random(6));

                InpatientAdmission::create([
                    'admission_number' => $admissionNumber,
                    'patient_id' => $patient->id,
                    'source_type' => $sourceType,
                    'source_id' => $sourceId,
                    'attending_doctor_id' => $validated['attending_doctor_id'],                    'admitted_by' => auth()->id(),
                    'room_id' => $room->id,
                    'bed_id' => $bed->id,
                    'diagnosis' => $diagnosis,
                    'admission_notes' => $validated['admission_notes'] ?? null,
                    'admitted_at' => now(),
                    'status' => 'dirawat',
                ]);

                $bed->update([
                    'status' => 'terisi',
                ]);
            });

        } catch (ValidationException $e) {
            throw $e;
        }

        return redirect()
            ->route('administrasi_rawat_inap.admissions.index')
            ->with('success', 'Pasien berhasil diterima dan tempat tidur berhasil ditempatkan.');
    }

    /**
     * Mengambil data rekomendasi sesuai sumber.
     */
    private function getReferralSource(
        string $sourceType,
        int $sourceId,
        bool $lock = false
    ): array {
        if ($sourceType === 'igd') {
            $query = IgdVisit::with(['patient', 'assignedDoctor'])
                ->whereKey($sourceId)
                ->where('disposition', 'rawat_inap');

            if ($lock) {
                $query->lockForUpdate();
            }

            $source = $query->firstOrFail();

            return [
                $source->patient,
                $source->assignedDoctor,
                $source->diagnosis,
                $source,
            ];
        }

        if ($sourceType === 'rawat_jalan') {
            $query = Examination::with(['patient', 'doctor'])
                ->whereKey($sourceId)
                ->where('recommend_inpatient', true);

            if ($lock) {
                $query->lockForUpdate();
            }

            $source = $query->firstOrFail();

            return [
                $source->patient,
                $source->doctor,
                $source->diagnosis,
                $source,
            ];
        }

        abort(404, 'Sumber rekomendasi tidak dikenali.');
    }
}
