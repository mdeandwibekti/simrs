<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Patient;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function create(Patient $patient)
    {
        $doctor = auth()->user();

        $hasVisit = $patient->visits()
            ->where('doctor_id', $doctor->id)
            ->whereNotIn('status', ['selesai', 'batal'])
            ->exists();

        if (!$hasVisit) {
            abort(
                403,
                'Pasien ini tidak terdaftar untuk dokter Anda.'
            );
        }

        return match ($doctor->specialization) {

            'umum' => view(
                'dokter.examinations.umum',
                compact('patient')
            ),

            'anak' => view(
                'dokter.examinations.anak',
                compact('patient')
            ),

            'penyakit-dalam' => view(
                'dokter.examinations.penyakit-dalam',
                compact('patient')
            ),

            'bedah' => view(
                'dokter.examinations.bedah',
                compact('patient')
            ),

            'jantung' => view(
                'dokter.examinations.jantung',
                compact('patient')
            ),

            'mata' => view(
                'dokter.examinations.mata',
                compact('patient')
            ),

            'gigi' => view(
                'dokter.examinations.gigi',
                compact('patient')
            ),

            'kandungan' => view(
                'dokter.examinations.kandungan',
                compact('patient')
            ),

            default => abort(
                403,
                'Spesialisasi dokter belum ditentukan.'
            ),
        };
    }
    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'examination_date' => ['required', 'date'],

            'chief_complaint' => [
                'required',
                'string',
            ],

            'medical_history' => [
                'nullable',
                'string',
            ],

            'temperature' => [
                'nullable',
                'numeric',
                'min:25',
                'max:45',
            ],

            'blood_pressure' => [
                'nullable',
                'string',
                'max:20',
            ],

            'weight' => [
                'nullable',
                'numeric',
                'min:1',
                'max:500',
            ],

            'height' => [
                'nullable',
                'numeric',
                'min:30',
                'max:250',
            ],

            'physical_examination' => [
                'nullable',
                'string',
            ],

            'diagnosis' => [
                'required',
                'string',
            ],

            'treatment' => [
                'nullable',
                'string',
            ],

            'doctor_notes' => [
                'nullable',
                'string',
            ],
        ]);

        $validated['patient_id'] = $patient->id;
        $validated['doctor_id'] = auth()->id();

        MedicalRecord::create($validated);

        return redirect()
            ->route('dokter.patients.show', $patient)
            ->with('success', 'Pemeriksaan pasien berhasil disimpan.');
    }

    /**
     * Menampilkan riwayat pemeriksaan pasien
     */
    public function index(Patient $patient)
    {
        $medicalRecords = $patient->medicalRecords()
            ->with('doctor')
            ->latest('examination_date')
            ->get();

        return view(
            'dokter.medical_records.index',
            compact('patient', 'medicalRecords')
        );
    }

    /**
     * Menampilkan detail pemeriksaan
     */
    public function show(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['patient', 'doctor']);

        return view(
            'dokter.medical_records.show',
            compact('medicalRecord')
        );
    }
}