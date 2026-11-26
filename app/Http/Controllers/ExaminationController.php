<?php

namespace App\Http\Controllers;

use App\Models\Examination;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Medicine;
use App\Models\PrescriptionItem;
use Illuminate\Validation\ValidationException;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Support\Str;

class ExaminationController extends Controller
{
    /**
     * Menampilkan form pemeriksaan berdasarkan spesialisasi dokter.
     */
    public function create(Patient $patient)
    {
        $doctor = auth()->user();

        $visit = Visit::with([
                'patient',
                'doctor',
                'nursingAssessment.nurse',
            ])
            ->where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->whereIn('status', [
                'menunggu dokter',
                'diperiksa dokter',
            ])
            ->latest('visit_date')
            ->latest('id')
            ->first();

        if (!$visit) {
            return redirect()
                ->route('dokter.patients.index')
                ->with('error', 'Pasien belum memiliki kunjungan yang siap diperiksa dokter.');
        }

        if ($visit->status === 'menunggu dokter') {
            $visit->update([
                'status' => 'diperiksa dokter',
            ]);
        }

        $specialization = $doctor->specialization;

        if (!$specialization) {
            abort(403, 'Spesialisasi dokter belum ditentukan.');
        }

        // Ambil obat aktif yang masih memiliki stok.
        // Data ini akan digunakan pada pilihan obat di form resep.
        $medicines = Medicine::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return match ($specialization) {
            'umum' => view('dokter.examinations.umum', compact('patient', 'visit', 'medicines')),
            'anak' => view('dokter.examinations.anak', compact('patient', 'visit', 'medicines')),
            'penyakit-dalam' => view('dokter.examinations.penyakit-dalam', compact('patient', 'visit', 'medicines')),
            'bedah' => view('dokter.examinations.bedah', compact('patient', 'visit', 'medicines')),
            'jantung' => view('dokter.examinations.jantung', compact('patient', 'visit', 'medicines')),
            'mata' => view('dokter.examinations.mata', compact('patient', 'visit', 'medicines')),
            'gigi' => view('dokter.examinations.gigi', compact('patient', 'visit', 'medicines')),
            'kandungan' => view('dokter.examinations.kandungan', compact('patient', 'visit', 'medicines')),
            default => abort(403, 'Spesialisasi dokter belum memiliki form pemeriksaan.'),
        };
    }


    /**
     * Menyimpan pemeriksaan dokter.
     *
     * Alur:
     * Dokter mengisi pemeriksaan
     * ↓
     * Examination disimpan
     * ↓
     * Visit menjadi "menunggu farmasi"
     * ↓
     * Farmasi dapat memproses resep
     */
    public function store(Request $request, Patient $patient)
    {
        $doctor = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Cari kunjungan aktif pasien ke dokter yang sedang login
        |--------------------------------------------------------------------------
        */
        $visit = Visit::where('patient_id', $patient->id)
            ->where('doctor_id', $doctor->id)
            ->whereIn('status', [
                'menunggu dokter',
                'diperiksa dokter',
            ])
            ->latest('visit_date')
            ->latest('id')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Jika tidak ada kunjungan aktif, jangan izinkan pemeriksaan
        |--------------------------------------------------------------------------
        */
        if (!$visit) {
            return redirect()
                ->route('dokter.patients.index')
                ->with(
                    'error',
                    'Kunjungan pasien tidak ditemukan atau sudah tidak berada pada tahap pemeriksaan dokter.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Validasi umum
        |--------------------------------------------------------------------------
        */
        $commonRules = [

            'examination_date' => [
                'required',
                'date',
            ],

            'diagnosis' => [
                'nullable',
                'string',
            ],

            'treatment' => [
                'nullable',
                'string',
            ],

            'prescription' => [
                'nullable',
                'string',
            ],

            'doctor_notes' => [
                'nullable',
                'string',
            ],

            'recommend_inpatient' => [
                'required',
                'boolean',
            ],

            'inpatient_recommendation_notes' => [
                'nullable',
                'required_if:recommend_inpatient,1',
                'string',
                'max:5000',
            ],

            'prescriptions' => [
                'nullable',
                'array',
            ],

            'prescriptions.*.medicine_id' => [
                'nullable',
                'integer',
                'exists:medicines,id',
            ],

            'prescriptions.*.quantity' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'prescriptions.*.dosage' => [
                'nullable',
                'string',
                'max:255',
            ],

            'prescriptions.*.frequency' => [
                'nullable',
                'string',
                'max:255',
            ],

            'prescriptions.*.duration' => [
                'nullable',
                'string',
                'max:255',
            ],

            'prescriptions.*.instructions' => [
                'nullable',
                'string',
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | Validasi berdasarkan spesialisasi
        |--------------------------------------------------------------------------
        */
        $specializationRules = match ($doctor->specialization) {

            /*
            |--------------------------------------------------------------------------
            | DOKTER UMUM
            |--------------------------------------------------------------------------
            */
            'umum' => [

                'chief_complaint' => [
                    'required',
                    'string',
                ],

                'medical_history' => [
                    'nullable',
                    'string',
                ],

                'blood_pressure' => [
                    'nullable',
                    'string',
                    'max:20',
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

                'weight' => [
                    'nullable',
                    'numeric',
                ],

                'height' => [
                    'nullable',
                    'numeric',
                ],

                'physical_examination' => [
                    'nullable',
                    'string',
                ],
            ],


            /*
            |--------------------------------------------------------------------------
            | DOKTER ANAK
            |--------------------------------------------------------------------------
            */
            'anak' => [

                'chief_complaint' => [
                    'required',
                    'string',
                ],

                'medical_history' => [
                    'nullable',
                    'string',
                ],

                'birth_history' => [
                    'nullable',
                    'string',
                ],

                'immunization_history' => [
                    'nullable',
                    'string',
                ],

                'weight' => [
                    'nullable',
                    'numeric',
                ],

                'height' => [
                    'nullable',
                    'numeric',
                ],

                'head_circumference' => [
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

                'growth_development' => [
                    'nullable',
                    'string',
                ],

                'physical_examination' => [
                    'nullable',
                    'string',
                ],
            ],


            /*
            |--------------------------------------------------------------------------
            | PENYAKIT DALAM
            |--------------------------------------------------------------------------
            */
            'penyakit-dalam' => [

                'chief_complaint' => [
                    'required',
                    'string',
                ],

                'medical_history' => [
                    'nullable',
                    'string',
                ],

                'family_history' => [
                    'nullable',
                    'string',
                ],

                'medication_history' => [
                    'nullable',
                    'string',
                ],

                'blood_pressure' => [
                    'nullable',
                    'string',
                    'max:20',
                ],

                'pulse' => [
                    'nullable',
                    'integer',
                ],

                'temperature' => [
                    'nullable',
                    'numeric',
                ],

                'respiratory_rate' => [
                    'nullable',
                    'integer',
                ],

                'oxygen_saturation' => [
                    'nullable',
                    'numeric',
                ],

                'weight' => [
                    'nullable',
                    'numeric',
                ],

                'physical_examination' => [
                    'nullable',
                    'string',
                ],

                'laboratory_results' => [
                    'nullable',
                    'string',
                ],
            ],


            /*
            |--------------------------------------------------------------------------
            | DOKTER BEDAH
            |--------------------------------------------------------------------------
            */
            'bedah' => [

                'chief_complaint' => [
                    'required',
                    'string',
                ],

                'medical_history' => [
                    'nullable',
                    'string',
                ],

                'operation_history' => [
                    'nullable',
                    'string',
                ],

                'allergy_history' => [
                    'nullable',
                    'string',
                ],

                'complaint_location' => [
                    'nullable',
                    'string',
                ],

                'physical_examination' => [
                    'nullable',
                    'string',
                ],

                'wound_condition' => [
                    'nullable',
                    'string',
                ],

                'operation_indication' => [
                    'nullable',
                    'string',
                ],

                'operation_type' => [
                    'nullable',
                    'string',
                ],

                'preoperative_status' => [
                    'nullable',
                    'string',
                ],

                'operation_plan' => [
                    'nullable',
                    'string',
                ],
            ],


            /*
            |--------------------------------------------------------------------------
            | DOKTER JANTUNG
            |--------------------------------------------------------------------------
            */
            'jantung' => [

                'chief_complaint' => [
                    'required',
                    'string',
                ],

                'heart_history' => [
                    'nullable',
                    'string',
                ],

                'family_history' => [
                    'nullable',
                    'string',
                ],

                'blood_pressure' => [
                    'nullable',
                    'string',
                    'max:20',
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

                'weight' => [
                    'nullable',
                    'numeric',
                ],

                'heart_examination' => [
                    'nullable',
                    'string',
                ],

                'ekg_result' => [
                    'nullable',
                    'string',
                ],
            ],


            /*
            |--------------------------------------------------------------------------
            | DOKTER MATA
            |--------------------------------------------------------------------------
            */
            'mata' => [

                'chief_complaint' => [
                    'required',
                    'string',
                ],

                'eye_history' => [
                    'nullable',
                    'string',
                ],

                'affected_eye' => [
                    'nullable',
                    'string',
                ],

                'visual_acuity_right' => [
                    'nullable',
                    'string',
                ],

                'visual_acuity_left' => [
                    'nullable',
                    'string',
                ],

                'intraocular_pressure' => [
                    'nullable',
                    'string',
                ],

                'anterior_segment' => [
                    'nullable',
                    'string',
                ],

                'retina_examination' => [
                    'nullable',
                    'string',
                ],

                'eye_examination_result' => [
                    'nullable',
                    'string',
                ],
            ],


            /*
            |--------------------------------------------------------------------------
            | DOKTER GIGI
            |--------------------------------------------------------------------------
            */
            'gigi' => [

                'chief_complaint' => [
                    'required',
                    'string',
                ],

                'dental_history' => [
                    'nullable',
                    'string',
                ],

                'problem_teeth' => [
                    'nullable',
                    'string',
                ],

                'dental_examination' => [
                    'nullable',
                    'string',
                ],

                'gum_examination' => [
                    'nullable',
                    'string',
                ],

                'oral_condition' => [
                    'nullable',
                    'string',
                ],

                'odontogram' => [
                    'nullable',
                    'string',
                ],
            ],


            /*
            |--------------------------------------------------------------------------
            | DOKTER KANDUNGAN
            |--------------------------------------------------------------------------
            */
            'kandungan' => [

                'chief_complaint' => [
                    'required',
                    'string',
                ],

                'pregnancy_history' => [
                    'nullable',
                    'string',
                ],

                'last_menstrual_period' => [
                    'nullable',
                    'date',
                ],

                'gestational_age' => [
                    'nullable',
                    'string',
                ],

                'gravida' => [
                    'nullable',
                    'integer',
                ],

                'para' => [
                    'nullable',
                    'integer',
                ],

                'abortus' => [
                    'nullable',
                    'integer',
                ],

                'blood_pressure' => [
                    'nullable',
                    'string',
                    'max:20',
                ],

                'weight' => [
                    'nullable',
                    'numeric',
                ],

                'fundal_height' => [
                    'nullable',
                    'numeric',
                ],

                'fetal_heart_rate' => [
                    'nullable',
                    'integer',
                ],

                'pregnancy_complaints' => [
                    'nullable',
                    'string',
                ],

                'ultrasound_result' => [
                    'nullable',
                    'string',
                ],
            ],

            default => [],
        };


        /*
        |--------------------------------------------------------------------------
        | Validasi request
        |--------------------------------------------------------------------------
        */
        $validated = $request->validate(
            array_merge(
                $commonRules,
                $specializationRules
            )
        );


        /*
        |--------------------------------------------------------------------------
        | Pisahkan data umum dengan data khusus spesialisasi
        |--------------------------------------------------------------------------
        */
        $examinationData = $validated;

        unset(
            $examinationData['examination_date'],
            $examinationData['diagnosis'],
            $examinationData['treatment'],
            $examinationData['prescription'],
            $examinationData['prescriptions'],
            $examinationData['doctor_notes'],
            $examinationData['recommend_inpatient'],
            $examinationData['inpatient_recommendation_notes']
        );


        /*
        |--------------------------------------------------------------------------
        | Data yang disimpan ke tabel examinations
        |--------------------------------------------------------------------------
        */
        $examinationDataToSave = [

            'patient_id' => $patient->id,

            'doctor_id' => $doctor->id,

            'visit_id' => $visit->id,

            'examination_date' => $validated['examination_date'],

            'diagnosis' => $validated['diagnosis'] ?? null,

            'treatment' => $validated['treatment'] ?? null,

            'prescription' => $validated['prescription'] ?? null,

            'doctor_notes' => $validated['doctor_notes'] ?? null,

            'recommend_inpatient' => (bool) $validated['recommend_inpatient'],

            'inpatient_recommendation_notes' =>
                $validated['recommend_inpatient'] == 1
                    ? $validated['inpatient_recommendation_notes']
                    : null,

            /*
            |--------------------------------------------------------------------------
            | Data khusus dokter disimpan sebagai JSON
            |--------------------------------------------------------------------------
            */
            'examination_data' => $examinationData,
        ];


        /*
            |--------------------------------------------------------------------------
            | Ambil resep yang benar-benar dipilih dokter
            |--------------------------------------------------------------------------
            */

            $prescriptions = collect($validated['prescriptions'] ?? [])
                ->filter(function ($item) {
                    return !empty($item['medicine_id']);
                })
                ->values();

            /*
            |--------------------------------------------------------------------------
            | Pastikan setiap obat yang dipilih memiliki jumlah
            |--------------------------------------------------------------------------
            */

            foreach ($prescriptions as $index => $item) {
                if (empty($item['quantity']) || (int) $item['quantity'] < 1) {
                    throw ValidationException::withMessages([
                        "prescriptions.{$index}.quantity" =>
                            'Jumlah obat wajib diisi minimal 1.',
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Simpan pemeriksaan dan resep dalam satu transaksi
            |--------------------------------------------------------------------------
            */

            DB::transaction(function () use (
                $examinationDataToSave,
                $visit,
                $prescriptions
            ) {
                // Simpan data pemeriksaan dokter.
                $examination = Examination::create($examinationDataToSave);

                // Simpan setiap obat yang diresepkan dokter.
                foreach ($prescriptions as $item) {

                    // Pastikan obat masih aktif dan tersedia.
                    $medicine = Medicine::where('id', $item['medicine_id'])
                        ->where('is_active', true)
                        ->lockForUpdate()
                        ->first();

                    if (!$medicine || $medicine->stock < 1) {
                        throw ValidationException::withMessages([
                            'prescriptions' =>
                                'Salah satu obat tidak aktif atau stoknya sudah habis. Silakan periksa kembali resep.',
                        ]);
                    }

                    PrescriptionItem::create([
                        'examination_id' => $examination->id,
                        'visit_id' => $visit->id,
                        'medicine_id' => $medicine->id,

                        'quantity' => (int) $item['quantity'],

                        'dosage' => $item['dosage'] ?? null,
                        'frequency' => $item['frequency'] ?? null,
                        'duration' => $item['duration'] ?? null,
                        'instructions' => $item['instructions'] ?? null,

                        // Simpan harga saat resep dibuat.
                        'unit_price' => $medicine->selling_price,
                    ]);
                }

                // ============================================
                // MEMBUAT TAGIHAN OTOMATIS UNTUK PASIEN
                // ============================================

                // Cek apakah tagihan untuk kunjungan ini sudah ada.
                $invoice = Invoice::where('visit_id', $visit->id)
                    ->lockForUpdate()
                    ->first();

                if (!$invoice) {

                    // Ambil seluruh resep yang baru disimpan.
                    $prescriptionItems = $examination
                        ->prescriptionItems()
                        ->with('medicine')
                        ->get();

                    // Hitung subtotal obat.
                    $subtotalObat = 0;

                    foreach ($prescriptionItems as $item) {
                        $subtotalObat +=
                            (float) $item->unit_price * (int) $item->quantity;
                    }

                    // Buat nomor invoice.
                    $invoiceNumber = 'INV-' .
                        now()->format('Ymd') . '-' .
                        strtoupper(Str::random(6));

                    // Buat tagihan utama.
                    $invoice = Invoice::create([
                        'invoice_number' => $invoiceNumber,
                        'visit_id' => $visit->id,
                        'patient_id' => $visit->patient_id,
                        'doctor_id' => $visit->doctor_id,
                        'examination_id' => $examination->id,
                        'cashier_id' => null,

                        'subtotal' => $subtotalObat,
                        'discount' => 0,
                        'total' => $subtotalObat,

                        'status' => 'belum_bayar',
                        'payment_method' => null,
                        'amount_paid' => 0,
                        'change_amount' => 0,
                        'paid_at' => null,
                        'notes' => 'Tagihan otomatis dari pemeriksaan dokter.',
                    ]);

                    // Masukkan setiap obat ke rincian tagihan.
                    foreach ($prescriptionItems as $item) {

                        $harga = (float) $item->unit_price;
                        $jumlah = (int) $item->quantity;
                        $subtotal = $harga * $jumlah;

                        InvoiceItem::create([
                            'invoice_id' => $invoice->id,
                            'item_type' => 'obat',

                            'service_tariff_id' => null,
                            'medicine_id' => $item->medicine_id,
                            'prescription_item_id' => $item->id,

                            'item_name' => $item->medicine->name,
                            'quantity' => $jumlah,
                            'unit_price' => $harga,
                            'subtotal' => $subtotal,

                            'notes' => $item->instructions,
                        ]);
                    }
                }

                // Teruskan kunjungan ke Farmasi.
                $visit->update([
                    'status' => 'menunggu farmasi',
                ]);
            });


        /*
        |--------------------------------------------------------------------------
        | Kembali ke daftar pasien dokter
        |--------------------------------------------------------------------------
        */
        return redirect()
            ->route('dokter.patients.index')
            ->with(
                'success',
                'Pemeriksaan dokter berhasil disimpan dan pasien diteruskan ke Farmasi.'
            );
    }


    /**
     * Memastikan pasien memiliki kunjungan ke dokter yang sedang login.
     */
    private function authorizeDoctor(Patient $patient): void
    {
        $hasVisit = Visit::where('patient_id', $patient->id)
            ->where('doctor_id', auth()->id())
            ->exists();

        if (!$hasVisit) {
            abort(
                403,
                'Anda tidak memiliki akses ke data pasien ini.'
            );
        }
    }

    
}