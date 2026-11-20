<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MedicineStockController extends Controller
{
    /**
     * Riwayat pergerakan stok dan form pengelolaan stok.
     */
    public function index()
    {
        $medicines = Medicine::where('is_active', true)
            ->orderBy('name')
            ->get();

        $movements = MedicineStockMovement::with([
            'medicine',
            'user',
        ])
            ->latest()
            ->paginate(20);

        return view('admin.medicines.stock', compact(
            'medicines',
            'movements'
        ));
    }

    /**
     * Mencatat stok masuk, keluar, atau penyesuaian.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'medicine_id' => [
                'required',
                'integer',
                'exists:medicines,id',
            ],
            'type' => [
                'required',
                'in:masuk,keluar,penyesuaian',
            ],
            'quantity' => [
                'nullable',
                'required_unless:type,penyesuaian',
                'integer',
                'min:1',
            ],
            'stock_target' => [
                'nullable',
                'required_if:type,penyesuaian',
                'integer',
                'min:0',
            ],
            'reference' => [
                'nullable',
                'string',
                'max:255',
            ],
            'notes' => [
                'required',
                'string',
                'max:3000',
            ],
        ]);

        DB::transaction(function () use ($validated) {

            // Kunci data obat agar perubahan stok tidak bertabrakan.
            $medicine = Medicine::whereKey($validated['medicine_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$medicine->is_active) {
                throw ValidationException::withMessages([
                    'medicine_id' => 'Obat sudah nonaktif dan tidak dapat diproses.',
                ]);
            }

            $stockBefore = (int) $medicine->stock;
            $type = $validated['type'];

            if ($type === 'masuk') {
                $quantity = (int) $validated['quantity'];
                $stockAfter = $stockBefore + $quantity;

            } elseif ($type === 'keluar') {
                $quantity = (int) $validated['quantity'];

                if ($stockBefore < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stok {$medicine->name} tidak mencukupi. Stok tersedia: {$stockBefore}.",
                    ]);
                }

                $stockAfter = $stockBefore - $quantity;

            } else {
                // Penyesuaian menggunakan jumlah stok fisik sebagai target.
                $stockAfter = (int) $validated['stock_target'];
                $quantity = abs($stockAfter - $stockBefore);

                if ($quantity === 0) {
                    throw ValidationException::withMessages([
                        'stock_target' => 'Jumlah stok fisik sama dengan stok sistem. Tidak ada perubahan yang perlu dicatat.',
                    ]);
                }
            }

            $medicine->update([
                'stock' => $stockAfter,
            ]);

            MedicineStockMovement::create([
                'medicine_id' => $medicine->id,
                'user_id' => auth()->id(),
                'type' => $type,
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'],
            ]);
        });

        return redirect()
            ->route('admin.medicines.stock')
            ->with('success', 'Perubahan stok berhasil disimpan.');
    }
}
