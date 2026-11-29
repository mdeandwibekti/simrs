<?php

namespace App\Http\Controllers;

use App\Models\InpatientAdmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InpatientNurseController extends Controller
{
    /**
     * Dashboard utama perawat rawat inap.
     */
    public function dashboard()
    {
        $activeAdmissions = InpatientAdmission::query()
            ->where('status', 'dirawat');

        // Total pasien yang sedang dirawat.
        $totalPatients = (clone $activeAdmissions)->count();

        // Pasien yang belum memiliki asesmen awal keperawatan.
        $patientsWithoutAssessment = (clone $activeAdmissions)
            ->whereDoesntHave('nursingAssessment')
            ->count();

        // Pasien yang sudah memiliki asesmen.
        $patientsWithAssessment = (clone $activeAdmissions)
            ->whereHas('nursingAssessment')
            ->count();

        // Daftar pasien rawat inap.
        $admissions = (clone $activeAdmissions)
            ->with([
                'patient',
                'room',
                'bed',
                'attendingDoctor',
                'nursingAssessment',
            ])
            ->orderByDesc('admitted_at')
            ->paginate(10);

        return view('perawat_rawat_inap.dashboard', compact(
            'totalPatients',
            'patientsWithoutAssessment',
            'patientsWithAssessment',
            'admissions'
        ));
    }

    public function show(InpatientAdmission $admission)
    {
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

        return view('perawat_rawat_inap.patients.show', compact(
            'admission'
        ));
    }


    /**
     * Menampilkan form asesmen awal keperawatan.
     */
    public function createAssessment(InpatientAdmission $admission)
    {
        abort_unless($admission->status === 'dirawat', 404);

        $admission->load(['patient', 'nursingAssessment']);

        return view('perawat_rawat_inap.assessments.create', compact(
            'admission'
        ));
    }

    /**
     * Menyimpan asesmen awal keperawatan.
     */
    public function storeAssessment(Request $request, InpatientAdmission $admission)
    {
        $validated = $request->validate([
            'blood_pressure' => ['nullable', 'string', 'max:20'],
            'blood_sugar' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'height' => ['nullable', 'numeric', 'min:0', 'max:300'],
            'temperature' => ['nullable', 'numeric', 'min:25', 'max:45'],
            'pulse' => ['nullable', 'integer', 'min:0', 'max:300'],
            'respiratory_rate' => ['nullable', 'integer', 'min:0', 'max:100'],
            'oxygen_saturation' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'complaint' => ['nullable', 'string', 'max:5000'],
            'nursing_assessment' => ['required', 'string', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'nursing_assessment.required' => 'Hasil pengkajian keperawatan wajib diisi.',
            'temperature.min' => 'Suhu tubuh tidak boleh kurang dari 25°C.',
            'temperature.max' => 'Suhu tubuh tidak boleh lebih dari 45°C.',
            'oxygen_saturation.max' => 'Saturasi oksigen maksimal 100%.',
        ]);

        DB::transaction(function () use ($admission, $validated) {

            $lockedAdmission = InpatientAdmission::whereKey($admission->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedAdmission->status !== 'dirawat') {
                throw ValidationException::withMessages([
                    'nursing_assessment' => 'Pasien tidak sedang menjalani rawat inap aktif.',
                ]);
            }

            $lockedAdmission->nursingAssessment()->updateOrCreate(
                [],
                array_merge($validated, [
                    'nurse_id' => auth()->id(),
                ])
            );
        });

        return redirect()
            ->route('perawat_rawat_inap.patients.show', $admission->id)
            ->with('success', 'Asesmen awal keperawatan berhasil disimpan.');
    }

    
    /**
     * Menampilkan form catatan perkembangan SOAP.
     */
    public function createNote(InpatientAdmission $admission)
    {
        abort_unless($admission->status === 'dirawat', 404);

        $admission->load([
            'patient',
            'room',
            'bed',
            'attendingDoctor',
            'doctorVisits.doctor',
        ]);

        return view('perawat_rawat_inap.notes.create', compact(
            'admission'
        ));
    }

    /**
     * Menyimpan catatan perkembangan SOAP.
     */
    public function storeNote(Request $request, InpatientAdmission $admission)
    {
        $validated = $request->validate([
            'recorded_at' => ['required', 'date'],
            'subjective' => ['nullable', 'string', 'max:10000'],
            'objective' => ['nullable', 'string', 'max:10000'],
            'assessment' => ['required', 'string', 'max:10000'],
            'plan' => ['required', 'string', 'max:10000'],
            'intervention' => ['nullable', 'string', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ], [
            'recorded_at.required' => 'Tanggal dan waktu pencatatan wajib diisi.',
            'assessment.required' => 'Assessment atau masalah keperawatan wajib diisi.',
            'plan.required' => 'Rencana tindakan keperawatan wajib diisi.',
        ]);

        DB::transaction(function () use ($admission, $validated) {

            $lockedAdmission = InpatientAdmission::whereKey($admission->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedAdmission->status !== 'dirawat') {
                throw ValidationException::withMessages([
                    'assessment' => 'Pasien tidak sedang menjalani rawat inap aktif.',
                ]);
            }

            $lockedAdmission->nursingNotes()->create(
                array_merge($validated, [
                    'nurse_id' => auth()->id(),
                ])
            );
        });

        return redirect()
            ->route('perawat_rawat_inap.patients.show', $admission->id)
            ->with('success', 'Catatan perkembangan keperawatan berhasil disimpan.');
    }
}
