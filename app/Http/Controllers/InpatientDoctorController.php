<?php

namespace App\Http\Controllers;

use App\Models\InpatientAdmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InpatientDoctorController extends Controller
{
    /**
     * Dashboard dokter rawat inap.
     */
    public function dashboard()
    {
        $doctorId = auth()->id();

        $baseQuery = InpatientAdmission::where(
            'attending_doctor_id',
            $doctorId
        )->where('status', 'dirawat');

        $totalPatients = (clone $baseQuery)->count();

        $visitedToday = (clone $baseQuery)
            ->whereHas('doctorVisits', function ($query) {
                $query->whereDate('visited_at', now()->toDateString());
            })
            ->count();

        $pendingVisits = max(0, $totalPatients - $visitedToday);

        $admissions = (clone $baseQuery)
            ->with([
                'patient',
                'room',
                'bed',
                'nursingAssessment',
            ])
            ->withCount('doctorVisits')
            ->orderByDesc('admitted_at')
            ->paginate(10);

        return view('dokter_rawat_inap.dashboard', compact(
            'totalPatients',
            'visitedToday',
            'pendingVisits',
            'admissions'
        ));
    }

    /**
     * Detail pasien rawat inap.
     */
    public function show(InpatientAdmission $admission)
    {
        $this->authorizeAdmission($admission);

        $admission->load([
            'patient',
            'room',
            'bed',
            'attendingDoctor',
            'admittedBy',
            'nursingAssessment.nurse',
            'nursingNotes.nurse',
            'doctorVisits.doctor',
        ]);

        return view('dokter_rawat_inap.patients.show', compact(
            'admission'
        ));
    }

    /**
     * Form visite dokter.
     */
    public function createVisit(InpatientAdmission $admission)
    {
        $this->authorizeAdmission($admission);

        abort_unless($admission->status === 'dirawat', 404);

        $admission->load([
            'patient',
            'room',
            'bed',
        ]);

        return view('dokter_rawat_inap.visits.create', compact(
            'admission'
        ));
    }

    /**
     * Menyimpan hasil visite dokter.
     */
    public function storeVisit(
        Request $request,
        InpatientAdmission $admission
    ) {
        $this->authorizeAdmission($admission);

        $validated = $request->validate([
            'visited_at' => ['required', 'date'],
            'subjective' => ['nullable', 'string', 'max:10000'],
            'objective' => ['nullable', 'string', 'max:10000'],
            'medical_assessment' => ['required', 'string', 'max:10000'],
            'diagnosis' => ['nullable', 'string', 'max:5000'],
            'medical_instructions' => ['nullable', 'string', 'max:10000'],
            'treatment_plan' => ['nullable', 'string', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'visited_at.required' => 'Tanggal dan waktu visite wajib diisi.',
            'medical_assessment.required' => 'Evaluasi medis wajib diisi.',
        ]);

        DB::transaction(function () use ($admission, $validated) {
            $lockedAdmission = InpatientAdmission::whereKey($admission->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedAdmission->attending_doctor_id !== auth()->id()
                || $lockedAdmission->status !== 'dirawat'
            ) {
                throw ValidationException::withMessages([
                    'medical_assessment' =>
                        'Pasien tidak lagi berada dalam tanggung jawab dokter ini atau sudah tidak dirawat.',
                ]);
            }

            $lockedAdmission->doctorVisits()->create(
                array_merge($validated, [
                    'doctor_id' => auth()->id(),
                ])
            );

            // Diagnosis masuk tidak ditimpa oleh diagnosis hasil visite.
        });

        return redirect()
            ->route('dokter_rawat_inap.patients.show', $admission->id)
            ->with('success', 'Hasil visite dokter berhasil disimpan.');
    }


    /**
     * Form pengajuan pulang pasien.
     */
    public function createDischarge(InpatientAdmission $admission)
    {
        $this->authorizeAdmission($admission);

        abort_unless($admission->status === 'dirawat', 404);

        $admission->load(['patient', 'room', 'bed']);

        return view('dokter_rawat_inap.discharges.create', compact(
            'admission'
        ));
    }

    /**
     * Menyimpan pengajuan pulang oleh dokter.
     */
    public function storeDischarge(
        Request $request,
        InpatientAdmission $admission
    ) {
        $this->authorizeAdmission($admission);

        $validated = $request->validate([
            'final_diagnosis' => ['required', 'string', 'max:10000'],
            'discharge_condition' => [
                'required',
                'in:sembuh,membaik,belum_sembuh,rujuk,pulang_atas_permintaan_sendiri'
            ],
            'discharge_summary' => ['required', 'string', 'max:15000'],
            'discharge_instructions' => ['required', 'string', 'max:10000'],
        ], [
            'final_diagnosis.required' => 'Diagnosis akhir wajib diisi.',
            'discharge_condition.required' => 'Kondisi pasien saat pulang wajib dipilih.',
            'discharge_summary.required' => 'Ringkasan pulang wajib diisi.',
            'discharge_instructions.required' => 'Instruksi setelah pulang wajib diisi.',
        ]);

        DB::transaction(function () use ($admission, $validated) {
            $lockedAdmission = InpatientAdmission::whereKey($admission->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                (int) $lockedAdmission->attending_doctor_id !== (int) auth()->id()
                || $lockedAdmission->status !== 'dirawat'
            ) {
                throw ValidationException::withMessages([
                    'final_diagnosis' =>
                        'Pasien tidak lagi dalam status dirawat atau bukan tanggung jawab dokter ini.',
                ]);
            }

            $lockedAdmission->update([
                'final_diagnosis' => $validated['final_diagnosis'],
                'discharge_condition' => $validated['discharge_condition'],
                'discharge_summary' => $validated['discharge_summary'],
                'discharge_instructions' => $validated['discharge_instructions'],
                'discharge_requested_at' => now(),
                'discharge_requested_by' => auth()->id(),
                'status' => 'menunggu_pulang',
            ]);
        });

        return redirect()
            ->route('dokter_rawat_inap.patients.show', $admission->id)
            ->with(
                'success',
                'Pengajuan pulang berhasil dikirim ke administrasi rawat inap. Tempat tidur belum dibebaskan.'
            );
    }


    /**
     * Memastikan pasien merupakan tanggung jawab dokter yang login.
     */
    private function authorizeAdmission(InpatientAdmission $admission): void
    {
        abort_unless(
            (int) $admission->attending_doctor_id === (int) auth()->id(),
            403,
            'Pasien ini bukan tanggung jawab Anda.'
        );
    }
}
