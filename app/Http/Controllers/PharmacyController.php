<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\PrescriptionItem;
use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PharmacyController extends Controller
{
    /**
     * Dashboard Farmasi
     */
    public function dashboard()
    {
        $today = now()->toDateString();

        // Jumlah resep yang menunggu diproses hari ini
        $waitingCount = Visit::whereDate('visit_date', $today)
            ->where('status', 'menunggu farmasi')
            ->whereHas('examination')
            ->count();

        // Jumlah resep yang sedang diproses hari ini
        $processingCount = Visit::whereDate('visit_date', $today)
            ->where('status', 'obat diproses')
            ->whereHas('examination')
            ->count();

        // Jumlah pasien yang sudah selesai hari ini
        $completedTodayCount = Visit::whereDate('visit_date', $today)
            ->where('status', 'selesai')
            ->whereHas('examination')
            ->count();

        /*
         * Daftar resep aktif.
         *
         * Yang ditampilkan hanya:
         * - menunggu farmasi
         * - obat diproses
         */
        $activePrescriptions = Visit::with([
                'patient',
                'doctor',
                'examination',
                'nursingAssessment',
            ])
            ->whereIn('status', [
                'menunggu farmasi',
                'obat diproses',
            ])
            ->whereHas('examination')
            ->latest('visit_date')
            ->latest('id')
            ->take(10)
            ->get();

        return view('farmasi.dashboard', compact(
            'waitingCount',
            'processingCount',
            'completedTodayCount',
            'activePrescriptions'
        ));
    }


    /**
     * Menampilkan seluruh antrean resep.
     */
    public function index()
    {
        $prescriptions = Visit::with([
                'patient',
                'doctor',
                'examination',
                'nursingAssessment',
            ])
            ->whereIn('status', [
                'menunggu farmasi',
                'obat diproses',
            ])
            ->whereHas('examination')
            ->orderByRaw("
                CASE
                    WHEN status = 'menunggu farmasi' THEN 1
                    WHEN status = 'obat diproses' THEN 2
                    ELSE 3
                END
            ")
            ->latest('visit_date')
            ->latest('id')
            ->get();

        return view(
            'farmasi.prescriptions.index',
            compact('prescriptions')
        );
    }


    /**
     * Detail resep pasien.
     */
    public function show(Visit $visit)
    {
        $visit->load([
            'patient',
            'doctor',
            'examination',
            'nursingAssessment',
            'pharmacyOfficer',
        ]);

        /*
         * Pasien hanya boleh dibuka jika
         * sudah sampai tahap Farmasi.
         */
        if (!in_array($visit->status, [
            'menunggu farmasi',
            'obat diproses',
            'selesai',
        ])) {
            return redirect()
                ->route('farmasi.prescriptions.index')
                ->with(
                    'error',
                    'Kunjungan ini belum sampai pada tahap Farmasi.'
                );
        }

        /*
         * Pastikan pemeriksaan dokter tersedia.
         */
        if (!$visit->examination) {
            return redirect()
                ->route('farmasi.prescriptions.index')
                ->with(
                    'error',
                    'Pemeriksaan dokter atau resep belum tersedia.'
                );
        }

        return view(
            'farmasi.prescriptions.show',
            compact('visit')
        );
    }


    /**
     * Memulai proses obat.
     *
     * menunggu farmasi
     *        ↓
     * obat diproses
     */
    public function process(Visit $visit)
    {
        if ($visit->status !== 'menunggu farmasi') {
            return back()->with(
                'error',
                'Pasien tidak berada dalam antrean Farmasi.'
            );
        }

        /*
         * Pastikan resep dokter tersedia.
         */
        if (!$visit->examination) {
            return back()->with(
                'error',
                'Resep dokter belum tersedia.'
            );
        }

        $visit->update([
            'status' => 'obat diproses',
            'pharmacy_officer_id' => auth()->id(),
        ]);

        return back()->with(
            'success',
            'Resep berhasil masuk ke proses Farmasi.'
        );
    }


    /**
     * Menyelesaikan penyerahan obat.
     *
     * obat diproses
     *       ↓
     * selesai
     */
    public function complete(Request $request, Visit $visit)
    {
        $validated = $request->validate([
            'pharmacy_notes' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ]);

        DB::transaction(function () use ($visit, $validated) {

            // Kunci kunjungan agar tidak diproses dua kali.
            $lockedVisit = Visit::whereKey($visit->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedVisit->status, [
                'menunggu farmasi',
                'obat diproses',
            ])) {
                throw ValidationException::withMessages([
                    'visit' => 'Resep sudah selesai atau tidak dapat diserahkan lagi.',
                ]);
            }

            // Pastikan pemeriksaan dokter tersedia.
            if (!$lockedVisit->examination()->exists()) {
                throw ValidationException::withMessages([
                    'visit' => 'Pemeriksaan dokter belum tersedia.',
                ]);
            }

            // Kunci dan periksa invoice.
            $invoice = Invoice::where('visit_id', $lockedVisit->id)
                ->lockForUpdate()
                ->first();

            if (!$invoice) {
                throw ValidationException::withMessages([
                    'invoice' => 'Tagihan pasien belum tersedia.',
                ]);
            }

            if (!$invoice->isPaid()) {
                throw ValidationException::withMessages([
                    'invoice' => 'Obat belum dapat diserahkan karena pembayaran pasien belum lunas.',
                ]);
            }

            // Ambil seluruh resep kunjungan.
            $prescriptions = PrescriptionItem::where(
                'visit_id',
                $lockedVisit->id
            )
                ->orderBy('medicine_id')
                ->lockForUpdate()
                ->get();

            if ($prescriptions->isEmpty()) {
                throw ValidationException::withMessages([
                    'prescriptions' => 'Tidak ditemukan resep obat untuk diserahkan.',
                ]);
            }

            // Pastikan setiap resep benar-benar masuk ke tagihan.
            $invoiceItems = InvoiceItem::where('invoice_id', $invoice->id)
                ->whereNotNull('prescription_item_id')
                ->get()
                ->keyBy('prescription_item_id');

            foreach ($prescriptions as $prescription) {
                $invoiceItem = $invoiceItems->get($prescription->id);

                if (
                    !$invoiceItem ||
                    $invoiceItem->medicine_id != $prescription->medicine_id ||
                    $invoiceItem->quantity != $prescription->quantity
                ) {
                    throw ValidationException::withMessages([
                        'invoice' => 'Rincian tagihan tidak sesuai dengan resep dokter. Periksa kembali tagihan pasien.',
                    ]);
                }
            }

            // Kelompokkan jumlah jika satu obat muncul
            // lebih dari satu kali dalam resep.
            $requiredMedicines = $prescriptions
                ->groupBy('medicine_id')
                ->map(function ($items) {
                    return $items->sum('quantity');
                });

            // Kunci seluruh obat berdasarkan urutan ID.
            $medicines = Medicine::whereIn(
                'id',
                $requiredMedicines->keys()
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Periksa semua stok sebelum mengurangi satu pun.
            foreach ($requiredMedicines as $medicineId => $quantity) {

                $medicine = $medicines->get($medicineId);

                if (!$medicine) {
                    throw ValidationException::withMessages([
                        'stock' => 'Data salah satu obat tidak ditemukan.',
                    ]);
                }

                if ($medicine->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok {$medicine->name} tidak mencukupi. Tersedia {$medicine->stock}, dibutuhkan {$quantity}.",
                    ]);
                }
            }

            // Semua stok sudah dipastikan mencukupi.
            // Sekarang kurangi stok dan catat pergerakannya.
            foreach ($requiredMedicines as $medicineId => $quantity) {

                $medicine = $medicines->get($medicineId);

                $stockBefore = $medicine->stock;
                $stockAfter = $stockBefore - $quantity;

                $medicine->update([
                    'stock' => $stockAfter,
                ]);

                MedicineStockMovement::create([
                    'medicine_id' => $medicine->id,
                    'user_id' => auth()->id(),
                    'type' => 'keluar',
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference' => 'PENYERAHAN KUNJUNGAN #' . $lockedVisit->id,
                    'notes' => 'Penyerahan obat farmasi untuk invoice ' . $invoice->invoice_number,
                ]);
            }

            // Selesaikan kunjungan setelah semua stok berhasil dikurangi.
            $lockedVisit->update([
                'status' => 'selesai',
                'pharmacy_officer_id' => auth()->id(),
                'pharmacy_notes' => $validated['pharmacy_notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('farmasi.prescriptions.index')
            ->with(
                'success',
                'Obat berhasil diserahkan. Stok obat dan riwayat pengeluaran berhasil diperbarui.'
            );
    }


    /**
     * Riwayat resep yang sudah selesai.
     */
    public function history()
    {
        $history = Visit::with([
                'patient',
                'doctor',
                'examination',
                'pharmacyOfficer',
            ])
            ->where('status', 'selesai')
            ->whereHas('examination')
            ->latest('visit_date')
            ->latest('id')
            ->paginate(20);

        return view(
            'farmasi.prescriptions.history',
            compact('history')
        );
    }
}