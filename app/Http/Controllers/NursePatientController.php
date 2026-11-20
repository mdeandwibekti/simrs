<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class NursePatientController extends Controller
{
    public function index()
    {
        $patients = Patient::latest()->get();

        return view(
            'perawat.patients.index',
            compact('patients')
        );
    }

    public function create()
    {
        return view('perawat.patients.create');
    }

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

        Patient::create($validated);

        return redirect()
            ->route('perawat.patients.index')
            ->with(
                'success',
                'Data pasien berhasil ditambahkan.'
            );
    }

    public function show(Patient $patient)
    {
        return view(
            'perawat.patients.show',
            compact('patient')
        );
    }

    public function edit(Patient $patient)
    {
        return view(
            'perawat.patients.edit',
            compact('patient')
        );
    }

    public function update(
        Request $request,
        Patient $patient
    ) {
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
            ->route(
                'perawat.patients.show',
                $patient
            )
            ->with(
                'success',
                'Data pasien berhasil diperbarui.'
            );
    }
}