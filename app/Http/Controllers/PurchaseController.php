<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseReceipt;
use App\Models\PurchaseReceiptItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class PurchaseController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PURCHASE
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $totalSuppliers = Supplier::where('is_active', true)->count();

        $totalOrders = PurchaseOrder::count();

        $pendingOrders = PurchaseOrder::whereIn('status', [
            'ordered',
            'partially_received',
        ])->count();

        $totalReceipts = PurchaseReceipt::count();

        $recentOrders = PurchaseOrder::with('supplier')
            ->latest()
            ->take(8)
            ->get();

        $recentReceipts = PurchaseReceipt::with([
            'purchaseOrder.supplier',
            'receiver',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.purchase.dashboard', compact(
            'totalSuppliers',
            'totalOrders',
            'pendingOrders',
            'totalReceipts',
            'recentOrders',
            'recentReceipts'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPLIER
    |--------------------------------------------------------------------------
    */

    public function suppliers()
    {
        $suppliers = Supplier::withCount('purchaseOrders')
            ->latest()
            ->paginate(15);

        return view('admin.purchase.suppliers.index', compact('suppliers'));
    }

    public function createSupplier()
    {
        return view('admin.purchase.suppliers.create');
    }

    public function storeSupplier(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['code'] = 'SUP-' . now()->format('ymdHis')
            . '-' . Str::upper(Str::random(4));

        $validated['is_active'] = true;

        Supplier::create($validated);

        return redirect()
            ->route('admin.purchase.suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function editSupplier(Supplier $supplier)
    {
        return view('admin.purchase.suppliers.edit', compact('supplier'));
    }

    public function updateSupplier(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $supplier->update($validated);

        return redirect()
            ->route('admin.purchase.suppliers.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | PURCHASE ORDER
    |--------------------------------------------------------------------------
    */

    public function orders()
    {
        $orders = PurchaseOrder::with([
            'supplier',
            'creator',
        ])
            ->latest()
            ->paginate(15);

        return view('admin.purchase.orders.index', compact('orders'));
    }

    public function createOrder()
    {
        $suppliers = Supplier::where('is_active', true)
            ->orderBy('name')
            ->get();

        $medicines = Medicine::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.purchase.orders.create', compact(
            'suppliers',
            'medicines'
        ));
    }

    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => [
                'required',
                'exists:suppliers,id',
            ],
            'order_date' => ['required', 'date'],
            'expected_date' => [
                'nullable',
                'date',
                'after_or_equal:order_date',
            ],
            'notes' => ['nullable', 'string'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => [
                'required',
                'distinct',
                'exists:medicines,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'items.*.unit_price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'items.*.notes' => ['nullable', 'string'],
        ]);

        $order = DB::transaction(function () use ($validated) {
            $supplier = Supplier::whereKey($validated['supplier_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$supplier->is_active) {
                throw ValidationException::withMessages([
                    'supplier_id' => 'Supplier sudah tidak aktif.',
                ]);
            }

            $order = PurchaseOrder::create([
                'po_number' => 'PO-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(5)),
                'supplier_id' => $supplier->id,
                'created_by' => auth()->id(),
                'order_date' => $validated['order_date'],
                'expected_date' => $validated['expected_date'] ?? null,
                'status' => 'draft',
                'subtotal' => 0,
                'notes' => $validated['notes'] ?? null,
            ]);

            $subtotal = 0;

            foreach ($validated['items'] as $item) {
                $medicine = Medicine::whereKey($item['medicine_id'])
                    ->where('is_active', true)
                    ->first();

                if (!$medicine) {
                    throw ValidationException::withMessages([
                        'items' => 'Ada obat yang tidak aktif atau tidak ditemukan.',
                    ]);
                }

                $lineTotal = (int) $item['quantity']
                    * (float) $item['unit_price'];

                $order->items()->create([
                    'medicine_id' => $medicine->id,
                    'quantity' => $item['quantity'],
                    'received_quantity' => 0,
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $lineTotal,
                    'notes' => $item['notes'] ?? null,
                ]);

                $subtotal += $lineTotal;
            }

            $order->update(['subtotal' => $subtotal]);

            return $order;
        });

        return redirect()
            ->route('admin.purchase.orders.show', $order)
            ->with('success', 'Purchase Order berhasil dibuat sebagai draft. Stok belum berubah.');
    }

    public function showOrder(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load([
            'supplier',
            'creator',
            'items.medicine',
            'receipts.receiver',
            'receipts.items.purchaseOrderItem.medicine',
        ]);

        return view('admin.purchase.orders.show', [
            'order' => $purchaseOrder,
        ]);
    }

    public function sendOrder(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status !== 'draft') {
            return back()->with('error', 'Hanya PO draft yang dapat dikirim.');
        }

        $purchaseOrder->update([
            'status' => 'ordered',
        ]);

        return back()->with('success', 'Purchase Order berhasil ditandai sebagai pesanan terkirim.');
    }

    public function cancelOrder(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('items');

        if (!in_array($purchaseOrder->status, ['draft', 'ordered'])) {
            return back()->with(
                'error',
                'PO ini tidak dapat dibatalkan karena sudah memiliki penerimaan barang.'
            );
        }

        if ($purchaseOrder->items->sum('received_quantity') > 0) {
            return back()->with('error', 'PO yang sudah menerima barang tidak dapat dibatalkan.');
        }

        $purchaseOrder->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Purchase Order berhasil dibatalkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | PENERIMAAN BARANG
    |--------------------------------------------------------------------------
    */

    public function receipts()
    {
        $receipts = PurchaseReceipt::with([
            'purchaseOrder.supplier',
            'receiver',
        ])
            ->latest()
            ->paginate(15);

        return view('admin.purchase.receipts.index', compact('receipts'));
    }

    public function createReceipt(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load([
            'supplier',
            'items.medicine',
        ]);

        if (!in_array($purchaseOrder->status, [
            'ordered',
            'partially_received',
        ])) {
            return redirect()
                ->route('admin.purchase.orders.show', $purchaseOrder)
                ->with('error', 'PO belum siap menerima barang atau sudah selesai.');
        }

        $receiptNumber = 'RCV-' . now()->format('YmdHis')
            . '-' . Str::upper(Str::random(5));

        return view('admin.purchase.receipts.create', compact(
            'purchaseOrder',
            'receiptNumber'
        ));
    }

    public function storeReceipt(Request $request, PurchaseOrder $purchaseOrder)
    {
        $validated = $request->validate([
            'receipt_number' => [
                'required',
                'string',
                'max:255',
                'unique:purchase_receipts,receipt_number',
            ],
            'received_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array'],
            'items.*.quantity_received' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        DB::transaction(function () use ($validated, $purchaseOrder) {
            // Kunci PO agar dua penerimaan tidak memproses pesanan yang sama bersamaan.
            $order = PurchaseOrder::whereKey($purchaseOrder->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($order->status, [
                'ordered',
                'partially_received',
            ])) {
                throw ValidationException::withMessages([
                    'items' => 'Status PO tidak mengizinkan penerimaan barang.',
                ]);
            }

            $orderItems = PurchaseOrderItem::where(
                'purchase_order_id',
                $order->id
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $receiptLines = [];
            $hasReceivedItem = false;

            foreach ($orderItems as $orderItem) {
                $quantity = (int) (
                    $validated['items'][$orderItem->id]['quantity_received'] ?? 0
                );

                if ($quantity === 0) {
                    continue;
                }

                $remaining = (int) $orderItem->quantity
                    - (int) $orderItem->received_quantity;

                if ($quantity > $remaining) {
                    throw ValidationException::withMessages([
                        "items.{$orderItem->id}.quantity_received" =>
                            "Jumlah penerimaan {$orderItem->medicine->name} melebihi sisa pesanan ({$remaining}).",
                    ]);
                }

                $hasReceivedItem = true;

                $receiptLines[] = [
                    'order_item' => $orderItem,
                    'quantity' => $quantity,
                ];
            }

            if (!$hasReceivedItem) {
                throw ValidationException::withMessages([
                    'items' => 'Masukkan minimal satu jumlah obat yang diterima.',
                ]);
            }

            // Nomor penerimaan yang sama tidak dapat disimpan dua kali.
            $receipt = PurchaseReceipt::create([
                'receipt_number' => $validated['receipt_number'],
                'purchase_order_id' => $order->id,
                'received_by' => auth()->id(),
                'received_date' => $validated['received_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($receiptLines as $line) {
                $orderItem = $line['order_item'];
                $quantity = $line['quantity'];

                $medicine = Medicine::whereKey($orderItem->medicine_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$medicine->is_active) {
                    throw ValidationException::withMessages([
                        'items' => "Obat {$medicine->name} sudah tidak aktif.",
                    ]);
                }

                $stockBefore = (int) $medicine->stock;
                $stockAfter = $stockBefore + $quantity;

                // Tambahkan stok sesuai jumlah yang benar-benar diterima.
                $medicine->update([
                    'stock' => $stockAfter,
                    'purchase_price' => $orderItem->unit_price,
                ]);

                $orderItem->increment('received_quantity', $quantity);

                $receipt->items()->create([
                    'purchase_order_item_id' => $orderItem->id,
                    'quantity_received' => $quantity,
                    'unit_price' => $orderItem->unit_price,
                ]);

                // Catat ke histori Inventory yang sudah ada.
                MedicineStockMovement::create([
                    'medicine_id' => $medicine->id,
                    'user_id' => auth()->id(),
                    'type' => 'masuk',
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference' => $receipt->receipt_number,
                    'notes' => 'Penerimaan Purchase Order ' . $order->po_number,
                ]);
            }

            $order->load('items');

            $allReceived = $order->items->every(
                fn ($item) => (int) $item->received_quantity >= (int) $item->quantity
            );

            $order->update([
                'status' => $allReceived ? 'received' : 'partially_received',
            ]);
        });

        return redirect()
            ->route('admin.purchase.orders.show', $purchaseOrder)
            ->with('success', 'Penerimaan barang berhasil disimpan dan stok Inventory diperbarui.');
    }
}
