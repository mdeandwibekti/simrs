<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicine::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        $medicines = $query
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalMedicines = Medicine::count();

        $lowStockCount = Medicine::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->where('is_active', true)->count();

        $activeCount = Medicine::where('is_active', true)->count();

        return view('admin.medicines.index', compact(
            'medicines',
            'totalMedicines',
            'lowStockCount',
            'activeCount'
        ));
    }

    public function create()
    {
        return view('admin.medicines.form', [
            'medicine' => new Medicine(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:medicines,code'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date'],
            'is_active' => ['required', 'boolean'],
            'description' => ['nullable', 'string', 'max:3000'],
        ]);

        DB::transaction(function () use ($validated) {
            $initialStock = (int) $validated['stock'];

            $medicine = Medicine::create($validated);

            if ($initialStock > 0) {
                MedicineStockMovement::create([
                    'medicine_id' => $medicine->id,
                    'user_id' => auth()->id(),
                    'type' => 'masuk',
                    'quantity' => $initialStock,
                    'stock_before' => 0,
                    'stock_after' => $initialStock,
                    'reference' => 'STOK AWAL',
                    'notes' => 'Pencatatan stok awal obat.',
                ]);
            }
        });

        return redirect()
            ->route('admin.medicines.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Medicine $medicine)
    {
        return view('admin.medicines.form', [
            'medicine' => $medicine,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('medicines', 'code')->ignore($medicine->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:50'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'expiry_date' => ['nullable', 'date'],
            'is_active' => ['required', 'boolean'],
            'description' => ['nullable', 'string', 'max:3000'],
        ]);

        // Stok tidak diubah melalui form edit.
        unset($validated['stock']);

        $medicine->update($validated);

        return redirect()
            ->route('admin.medicines.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Medicine $medicine)
    {
        // Obat yang pernah memiliki riwayat stok tidak dihapus.
        // Nonaktifkan saja agar riwayat tetap terjaga.
        if ($medicine->stockMovements()->exists()) {
            $medicine->update([
                'is_active' => false,
            ]);

            return redirect()
                ->route('admin.medicines.index')
                ->with(
                    'success',
                    'Obat dinonaktifkan karena sudah memiliki riwayat stok.'
                );
        }

        $medicine->delete();

        return redirect()
            ->route('admin.medicines.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }
}