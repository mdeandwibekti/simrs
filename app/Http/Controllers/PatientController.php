<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Menampilkan pasien milik dokter yang sedang login.
     */
    public function index()
    {
        $patients = Patient::where('doctor_id', auth()->id())
            ->latest()
            ->get();

        return view('dokter.patients.index', compact('patients'));
    }

    /**
     * Form tambah pasien.
     */
    public function create()
    {
        return view('dokter.patients.create');
    }

    /**
     * Menyimpan pasien baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => [
                'required',
                'string',
                'max:20',
                'unique:patients,nik',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'birth_date' => [
                'required',
                'date',
            ],

            'gender' => [
                'required',
                'in:Laki-laki,Perempuan',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'blood_type' => [
                'nullable',
                'string',
                'max:5',
            ],

            'allergies' => [
                'nullable',
                'string',
            ],
        ]);

        // Pasien otomatis menjadi milik dokter yang sedang login.
        $validated['doctor_id'] = auth()->id();

        Patient::create($validated);

        return redirect()
            ->route('dokter.patients.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    /**
     * Detail pasien.
     */
    public function show(Patient $patient)
    {
        $this->authorizeDoctor($patient);

        return view('dokter.patients.show', compact('patient'));
    }

    /**
     * Form edit pasien.
     */
    public function edit(Patient $patient)
    {
        $this->authorizeDoctor($patient);

        return view('dokter.patients.edit', compact('patient'));
    }

    /**
     * Update pasien.
     */
    public function update(Request $request, Patient $patient)
    {
        $this->authorizeDoctor($patient);

        $validated = $request->validate([
            'nik' => [
                'required',
                'string',
                'max:20',
                'unique:patients,nik,' . $patient->id,
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'birth_date' => [
                'required',
                'date',
            ],

            'gender' => [
                'required',
                'in:Laki-laki,Perempuan',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'blood_type' => [
                'nullable',
                'string',
                'max:5',
            ],

            'allergies' => [
                'nullable',
                'string',
            ],
        ]);

        $patient->update($validated);

        return redirect()
            ->route('dokter.patients.show', $patient)
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    /**
     * Memastikan pasien memang milik dokter yang sedang login.
     */
    private function authorizeDoctor(Patient $patient): void
    {
        if ($patient->doctor_id !== auth()->id()) {
            abort(
                403,
                'Anda tidak memiliki akses ke data pasien ini.'
            );
        }
    }
}