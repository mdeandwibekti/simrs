<?php

namespace App\Http\Controllers;

use App\Models\IgdVisit;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IgdNurseController extends Controller
{
    public function dashboard()
    {
        $today = now()->toDateString();

        $totalToday = IgdVisit::whereDate('arrival_at', $today)->count();

        $waitingTriage = IgdVisit::where('status', 'menunggu_triase')->count();

        $waitingDoctor = IgdVisit::where('status', 'menunggu_dokter')->count();

        $beingHandled = IgdVisit::where('status', 'ditangani')->count();

        $completed = IgdVisit::where('status', 'selesai')
            ->whereDate('arrival_at', $today)
            ->count();

        $visits = IgdVisit::with(['patient', 'latestAssessment'])
            ->whereDate('arrival_at', $today)
            ->orderByRaw("
                CASE triage_level
                    WHEN 'merah' THEN 1
                    WHEN 'kuning' THEN 2
                    WHEN 'hijau' THEN 3
                    WHEN 'hitam' THEN 4
                    ELSE 5
                END
            ")
            ->orderBy('arrival_at')
            ->paginate(15);

        return view('perawat_igd.dashboard', compact(
            'totalToday',
            'waitingTriage',
            'waitingDoctor',
            'beingHandled',
            'completed',
            'visits'
        ));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();

        return view('perawat_igd.visits.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_mode' => ['required', 'in:existing,new'],

            'patient_id' => [
                'required_if:patient_mode,existing',
                'nullable',
                'exists:patients,id',
            ],

            'nik' => [
                'required_if:patient_mode,new',
                'nullable',
                'digits:16',
                'unique:patients,nik',
            ],

            'name' => ['required_if:patient_mode,new', 'nullable', 'string', 'max:255'],
            'birth_date' => ['required_if:patient_mode,new', 'nullable', 'date', 'before_or_equal:today'],
            'gender' => ['required_if:patient_mode,new', 'nullable', 'in:Laki-laki,Perempuan'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'blood_type' => ['nullable', 'string', 'max:5'],
            'allergies' => ['nullable', 'string'],

            'chief_complaint' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ], [
            'nik.digits' => 'NIK harus terdiri dari 16 angka.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'patient_id.exists' => 'Data pasien tidak ditemukan.',
            'chief_complaint.required' => 'Keluhan utama wajib diisi.',
        ]);

        $visit = DB::transaction(function () use ($validated) {

            if ($validated['patient_mode'] === 'new') {
                $patient = Patient::create([
                    'nik' => $validated['nik'],
                    'name' => $validated['name'],
                    'birth_date' => $validated['birth_date'],
                    'gender' => $validated['gender'],
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'blood_type' => $validated['blood_type'] ?? null,
                    'allergies' => $validated['allergies'] ?? null,
                ]);
            } else {
                $patient = Patient::findOrFail($validated['patient_id']);
            }

            return IgdVisit::create([
                'visit_number' => 'IGD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'patient_id' => $patient->id,
                'registered_by' => auth()->id(),
                'arrival_at' => now(),
                'chief_complaint' => $validated['chief_complaint'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'menunggu_triase',
            ]);
        });

        return redirect()
            ->route('perawat_igd.visits.show', $visit)
            ->with('success', 'Pendaftaran pasien IGD berhasil.');
    }

    public function show(IgdVisit $visit)
    {
        $visit->load([
            'patient',
            'registeredBy',
            'assignedDoctor',
            'assessments.assessedBy',
            'treatments',
        ]);

        return view('perawat_igd.visits.show', compact('visit'));
    }

    public function triage(IgdVisit $visit)
    {
        $visit->load('patient');

        return view('perawat_igd.visits.triage', compact('visit'));
    }

    public function storeTriage(Request $request, IgdVisit $visit)
    {
        if ($visit->status !== 'menunggu_triase') {
            return back()->with('error', 'Triase awal untuk kunjungan ini sudah diproses.');
        }

        $validated = $request->validate([
            'triage_level' => ['required', 'in:merah,kuning,hijau,hitam'],
            'chief_complaint' => ['nullable', 'string'],
            'airway' => ['nullable', 'string', 'max:255'],
            'breathing' => ['nullable', 'string', 'max:255'],
            'circulation' => ['nullable', 'string', 'max:255'],
            'consciousness' => ['nullable', 'string', 'max:255'],
            'blood_pressure' => ['nullable', 'string', 'max:30'],
            'pulse' => ['nullable', 'integer', 'between:0,300'],
            'respiratory_rate' => ['nullable', 'integer', 'between:0,100'],
            'temperature' => ['nullable', 'numeric', 'between:25,45'],
            'oxygen_saturation' => ['nullable', 'numeric', 'between:0,100'],
            'pain_scale' => ['nullable', 'integer', 'between:0,10'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $visit) {
            $visit->assessments()->create([
                'assessed_by' => auth()->id(),
                'assessed_at' => now(),
                'triage_level' => $validated['triage_level'],
                'chief_complaint' => $validated['chief_complaint'] ?? null,
                'airway' => $validated['airway'] ?? null,
                'breathing' => $validated['breathing'] ?? null,
                'circulation' => $validated['circulation'] ?? null,
                'consciousness' => $validated['consciousness'] ?? null,
                'blood_pressure' => $validated['blood_pressure'] ?? null,
                'pulse' => $validated['pulse'] ?? null,
                'respiratory_rate' => $validated['respiratory_rate'] ?? null,
                'temperature' => $validated['temperature'] ?? null,
                'oxygen_saturation' => $validated['oxygen_saturation'] ?? null,
                'pain_scale' => $validated['pain_scale'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $visit->update([
                'triage_level' => $validated['triage_level'],
                'status' => 'menunggu_dokter',
            ]);
        });

        return redirect()
            ->route('perawat_igd.visits.show', $visit)
            ->with('success', 'Pemeriksaan triase berhasil disimpan.');
    }
}
