<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;

class VisitController extends Controller
{
    /**
     * Menampilkan daftar kunjungan untuk perawat.
     */
    public function index()
    {
        $visits = Visit::with(['patient', 'doctor'])
            ->latest('visit_date')
            ->latest()
            ->get();

        return view('perawat.visits.index', compact('visits'));
    }

    /**
     * Form membuat kunjungan baru.
     */
    public function create(Patient $patient)
    {
        $doctors = User::where('role', 'dokter')
            ->whereNotNull('specialization')
            ->orderBy('name')
            ->get();

        return view(
            'perawat.visits.create',
            compact('patient', 'doctors')
        );
    }

    /**
     * Simpan kunjungan.
     */
    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'doctor_id' => [
                'required',
                'exists:users,id',
            ],

            'visit_date' => [
                'required',
                'date',
            ],

            'queue_number' => [
                'required',
                'string',
                'max:20',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        // Pastikan dokter yang dipilih benar-benar dokter
        $doctor = User::where('id', $validated['doctor_id'])
            ->where('role', 'dokter')
            ->firstOrFail();

        $validated['patient_id'] = $patient->id;
        $validated['status'] = 'menunggu';

        Visit::create($validated);

        return redirect()
            ->route('perawat.visits.index')
            ->with(
                'success',
                'Kunjungan pasien berhasil dibuat dan pasien masuk ke antrean dokter.'
            );
    }

    /**
     * Menampilkan detail kunjungan.
     */
    public function show(Visit $visit)
    {
        $visit->load([
            'patient',
            'doctor',
            'registrationOfficer',
            'nursingAssessment.nurse',
            'examination.doctor',
            'pharmacyOfficer',
        ]);

        return view('perawat.visits.show', compact('visit'));
    }

    /**
     * Update status kunjungan.
     */
    public function updateStatus(Request $request, Visit $visit)
    {
        $request->validate([
            'status' => [
                'required',
                'in:menunggu,diperiksa perawat,menunggu dokter,diperiksa dokter,menunggu farmasi,obat diproses,selesai,batal',
            ],
        ]);

        $visit->update([
            'status' => $request->status,
        ]);

        return back()->with(
            'success',
            'Status kunjungan berhasil diperbarui.'
        );
    }
}