@extends('admin.purchase.layout')

@section('title', 'Penerimaan Barang')
@section('page-title', 'Penerimaan Barang')

@section('content')
<div class="max-w-6xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('admin.purchase.orders.show', $purchaseOrder) }}"
           class="text-sm font-semibold text-teal-600 hover:underline">
            ← Kembali ke Detail Purchase Order
        </a>

        <h1 class="text-2xl font-extrabold text-slate-800 mt-4">Penerimaan Barang</h1>
        <p class="text-sm text-slate-500 mt-1">
            Catat obat yang benar-benar diterima dari supplier.
        </p>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 mb-6">
        <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">
            <div>
                <p class="text-xs text-slate-400">Nomor Purchase Order</p>
                <h2 class="text-xl font-extrabold text-slate-800 mt-1">
                    {{ $purchaseOrder->po_number }}
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Supplier: {{ $purchaseOrder->supplier->name ?? '-' }}
                </p>
            </div>

            <span class="px-4 py-2 rounded-full bg-blue-50 text-blue-700 text-xs font-bold">
                {{ $purchaseOrder->status === 'ordered' ? 'Dipesan' : 'Diterima Sebagian' }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6 pt-5 border-t border-slate-100">
            <div>
                <p class="text-xs text-slate-400">Tanggal Pesanan</p>
                <p class="font-semibold text-slate-700 mt-1">
                    {{ $purchaseOrder->order_date?->format('d/m/Y') ?? '-' }}
                </p>
            </div>
            <div>
                <p class="text-xs text-slate-400">Estimasi Kedatangan</p>
                <p class="font-semibold text-slate-700 mt-1">
                    {{ $purchaseOrder->expected_date?->format('d/m/Y') ?? '-' }}
                </p>
            </div>
            <div>
                <p class="text-xs text-slate-400">Total Pesanan</p>
                <p class="font-bold text-teal-700 mt-1">
                    Rp {{ number_format((float) $purchaseOrder->subtotal, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.purchase.receipts.store', $purchaseOrder) }}"
          method="POST" id="receipt-form">
        @csrf

        <input type="hidden" name="receipt_number" value="{{ $receiptNumber }}">

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6">
            <div class="p-6 border-b border-slate-100">
                <h3 class="font-bold text-slate-800">Informasi Penerimaan</h3>
                <p class="text-xs text-slate-400 mt-1">
                    Isi nomor dan tanggal penerimaan barang.
                </p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nomor Penerimaan
                    </label>
                    <input type="text" value="{{ $receiptNumber }}" readonly
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-600">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tanggal Penerimaan <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="received_date"
                           value="{{ old('received_date', now()->format('Y-m-d')) }}"
                           max="{{ now()->format('Y-m-d') }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
                    @error('received_date')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Catatan Penerimaan
                    </label>
                    <textarea name="notes" rows="3"
                              placeholder="Contoh: Barang diterima dalam kondisi baik."
                              class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6">
            <div class="p-6 border-b border-slate-100">
                <h3 class="font-bold text-slate-800">Pemeriksaan Barang</h3>
                <p class="text-xs text-slate-400 mt-1">
                    Masukkan jumlah yang benar-benar diterima. Isi 0 jika barang belum datang.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Nama Obat</th>
                            <th class="px-6 py-4">Jumlah Pesanan</th>
                            <th class="px-6 py-4">Sudah Diterima</th>
                            <th class="px-6 py-4">Sisa Pesanan</th>
                            <th class="px-6 py-4">Harga Satuan</th>
                            <th class="px-6 py-4">Jumlah Diterima Sekarang</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($purchaseOrder->items as $item)
                            @php
                                $remaining = max(0, $item->quantity - $item->received_quantity);
                            @endphp

                            <tr>
                                <td class="px-6 py-5">
                                    <p class="font-bold text-slate-800">
                                        {{ $item->medicine->name ?? '-' }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1">
                                        {{ $item->medicine->code ?? '' }}
                                    </p>
                                </td>

                                <td class="px-6 py-5 font-semibold">
                                    {{ number_format($item->quantity) }}
                                    {{ $item->medicine->unit ?? '' }}
                                </td>

                                <td class="px-6 py-5 text-emerald-600 font-semibold">
                                    {{ number_format($item->received_quantity) }}
                                </td>

                                <td class="px-6 py-5 text-amber-600 font-semibold">
                                    {{ number_format($remaining) }}
                                </td>

                                <td class="px-6 py-5 text-slate-600">
                                    Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-5">
                                    <input type="hidden"
                                           name="items[{{ $item->id }}][purchase_order_item_id]"
                                           value="{{ $item->id }}">

                                    <input type="number"
                                           name="items[{{ $item->id }}][quantity_received]"
                                           min="0"
                                           max="{{ $remaining }}"
                                           value="{{ old('items.'.$item->id.'.quantity_received', 0) }}"
                                           data-remaining="{{ $remaining }}"
                                           class="received-input w-36 rounded-lg border border-slate-300 px-3 py-2.5 text-sm font-bold focus:border-teal-500 outline-none"
                                           {{ $remaining <= 0 ? 'disabled' : '' }}>

                                    <p class="text-xs text-slate-400 mt-1">
                                        Maksimal {{ number_format($remaining) }}
                                    </p>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-6">
            <div class="flex gap-3">
                <span class="text-amber-600 text-xl">ⓘ</span>
                <div>
                    <p class="font-bold text-amber-800 text-sm">Perhatian sebelum menyimpan</p>
                    <p class="text-xs text-amber-700 mt-1">
                        Pastikan jumlah barang sesuai dengan kondisi fisik yang diterima.
                        Barang yang dicatat akan langsung menambah stok Inventory dan membuat riwayat barang masuk.
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-end gap-3">
            <a href="{{ route('admin.purchase.orders.show', $purchaseOrder) }}"
               class="px-5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-600 text-center hover:bg-slate-100">
                Batal
            </a>

            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-teal-600 text-sm font-bold text-white hover:bg-teal-700">
                Simpan Penerimaan Barang
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.getElementById('receipt-form').addEventListener('submit', function (event) {
    const inputs = document.querySelectorAll('.received-input');
    let totalReceived = 0;
    let invalid = false;

    inputs.forEach(input => {
        const value = Number(input.value) || 0;
        const remaining = Number(input.dataset.remaining);

        if (value < 0 || value > remaining) {
            invalid = true;
        }

        totalReceived += value;
    });

    if (invalid) {
        event.preventDefault();
        alert('Jumlah penerimaan tidak boleh melebihi sisa pesanan.');
        return;
    }

    if (totalReceived <= 0) {
        event.preventDefault();
        alert('Masukkan jumlah minimal satu barang yang diterima.');
        return;
    }

    if (!confirm('Simpan penerimaan barang? Stok Inventory akan bertambah sesuai jumlah yang diterima.')) {
        event.preventDefault();
    }
});
</script>
@endpush
@endsection
