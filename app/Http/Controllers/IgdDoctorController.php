<?php

namespace App\Http\Controllers;

use App\Models\IgdVisit;
use App\Models\IgdTreatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class IgdDoctorController extends Controller
{
    public function dashboard()
    {
        $totalWaiting = IgdVisit::where('status', 'menunggu_dokter')
            ->count();

        $beingHandled = IgdVisit::where('status', 'ditangani')
            ->count();

        $completedToday = IgdVisit::where('status', 'selesai')
            ->whereDate('updated_at', today())
            ->count();

        $visits = IgdVisit::with([
                'patient',
                'latestAssessment',
            ])
            ->whereIn('status', [
                'menunggu_dokter',
                'ditangani',
            ])
            ->orderByRaw("
                CASE triage_level
                    WHEN 'merah' THEN 1
                    WHEN 'kuning' THEN 2
                    WHEN 'hijau' THEN 3
                    WHEN 'hitam' THEN 4
                    ELSE 5
                END
            ")
            ->orderBy('arrival_at', 'asc')
            ->paginate(15);

        return view('dokter_igd.dashboard', compact(
            'totalWaiting',
            'beingHandled',
            'completedToday',
            'visits'
        ));
    }

    /**
     * Detail kunjungan pasien IGD.
     */
    public function show(IgdVisit $visit)
    {
        $visit->load([
            'patient',
            'registeredBy',
            'assignedDoctor',
            'examinedBy',
            'latestAssessment.assessedBy',
            'assessments.assessedBy',
            'treatments.performedBy',
        ]);

        return view('dokter_igd.visits.show', compact('visit'));
    }

    /**
     * Form pemeriksaan dokter.
     */
    public function examination(IgdVisit $visit)
    {
        abort_unless(
            in_array($visit->status, ['menunggu_dokter', 'ditangani']),
            403,
            'Kunjungan ini tidak dapat diperiksa.'
        );

        $visit->load([
            'patient',
            'latestAssessment',
            'treatments',
        ]);

        return view('dokter_igd.visits.examination', compact('visit'));
    }

    /**
     * Simpan pemeriksaan dokter dan tindakan medis.
     */
    public function storeExamination(Request $request, IgdVisit $visit)
    {
        $validated = $request->validate([
            'doctor_assessment' => ['required', 'string'],
            'diagnosis' => ['required', 'string'],
            'doctor_notes' => ['nullable', 'string'],

            'disposition' => [
                'nullable',
                Rule::in(['pulang', 'rawat_inap', 'dirujuk']),
            ],

            'treatments' => ['nullable', 'array', 'max:20'],
            'treatments.0.treatment_type' => [
                'nullable',
                'required_with:treatments.0.treatment_name',
                'string',
                'max:100',
            ],

            'treatments.0.treatment_name' => [
                'nullable',
                'required_with:treatments.0.treatment_type',
                'string',
                'max:255',
            ],
            'treatments.*.description' => [
                'nullable',
                'string',
            ],
            'treatments.*.quantity' => [
                'nullable',
                'integer',
                'min:1',
                'max:10000',
            ],
        ]);

        DB::transaction(function () use ($validated, $visit) {
            $lockedVisit = IgdVisit::whereKey($visit->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedVisit->status, [
                'menunggu_dokter',
                'ditangani',
            ])) {
                abort(403, 'Kunjungan ini sudah tidak dapat diperiksa.');
            }

            $doctorId = auth()->id();

            $lockedVisit->doctor_assessment =
                $validated['doctor_assessment'];

            $lockedVisit->diagnosis =
                $validated['diagnosis'];

            $lockedVisit->doctor_notes =
                $validated['doctor_notes'] ?? null;

            $lockedVisit->examined_by = $doctorId;
            $lockedVisit->examined_at = now();
            $lockedVisit->assigned_doctor_id = $doctorId;

            if (!empty($validated['disposition'])) {
                $lockedVisit->disposition =
                    $validated['disposition'];

                $lockedVisit->status = 'selesai';
            } else {
                $lockedVisit->status = 'ditangani';
            }

            $lockedVisit->save();

            foreach ($validated['treatments'] ?? [] as $treatment) {
                if (empty($treatment['treatment_name'])) {
                    continue;
                }

                $quantity = (int) ($treatment['quantity'] ?? 1);

                $lockedVisit->treatments()->create([
                    'performed_by' => $doctorId,
                    'doctor_id' => $doctorId,
                    'treatment_type' => $treatment['treatment_type'],
                    'treatment_name' => $treatment['treatment_name'],
                    'description' => $treatment['description'] ?? null,
                    'quantity' => $quantity,
                    'unit_price' => 0,
                    'subtotal' => 0,
                    'status' => 'direncanakan',
                ]);
            }
        });

        return redirect()
            ->route('dokter_igd.visits.show', $visit->id)
            ->with('success', 'Pemeriksaan dokter berhasil disimpan.');
    }
}
