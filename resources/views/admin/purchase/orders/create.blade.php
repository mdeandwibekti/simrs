@extends('admin.purchase.layout')

@section('title', 'Buat Purchase Order')
@section('page-title', 'Buat Purchase Order')

@section('content')
<div class="max-w-6xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('admin.purchase.orders.index') }}"
           class="text-sm font-semibold text-teal-600 hover:underline">← Kembali ke Purchase Order</a>

        <h1 class="text-2xl font-extrabold text-slate-800 mt-4">Buat Purchase Order Baru</h1>
        <p class="text-sm text-slate-500 mt-1">Buat pesanan pembelian obat kepada supplier.</p>
    </div>

    @if($suppliers->isEmpty())
        <div class="mb-5 p-5 rounded-xl border border-amber-200 bg-amber-50 text-amber-800 text-sm">
            Belum ada supplier aktif. Tambahkan supplier terlebih dahulu sebelum membuat Purchase Order.
            <a href="{{ route('admin.purchase.suppliers.create') }}" class="font-bold underline ml-1">Tambah Supplier</a>
        </div>
    @endif

    @if($medicines->isEmpty())
        <div class="mb-5 p-5 rounded-xl border border-amber-200 bg-amber-50 text-amber-800 text-sm">
            Belum ada obat aktif di Master Obat. Tambahkan obat terlebih dahulu.
        </div>
    @endif

    <form action="{{ route('admin.purchase.orders.store') }}" method="POST" id="purchase-form">
        @csrf

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6">
            <div class="p-6 border-b border-slate-100">
                <h3 class="font-bold text-slate-800">Informasi Pemesanan</h3>
                <p class="text-xs text-slate-400 mt-1">Lengkapi informasi supplier dan tanggal pesanan.</p>
            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Supplier <span class="text-red-500">*</span>
                    </label>
                    <select name="supplier_id" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
                        <option value="">Pilih Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }} ({{ $supplier->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('supplier_id')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tanggal Pesanan <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="order_date"
                           value="{{ old('order_date', now()->format('Y-m-d')) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
                    @error('order_date')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Estimasi Kedatangan</label>
                    <input type="date" name="expected_date" value="{{ old('expected_date') }}"
                           min="{{ now()->format('Y-m-d') }}"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">
                    @error('expected_date')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Catatan Pesanan</label>
                    <textarea name="notes" rows="3"
                              placeholder="Catatan tambahan untuk supplier..."
                              class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-500 outline-none">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-6">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                <div>
                    <h3 class="font-bold text-slate-800">Daftar Obat yang Dipesan</h3>
                    <p class="text-xs text-slate-400 mt-1">Tambahkan satu atau beberapa jenis obat.</p>
                </div>

                <button type="button" id="add-item"
                        class="rounded-xl bg-teal-50 px-4 py-2.5 text-sm font-bold text-teal-700 hover:bg-teal-100">
                    + Tambah Obat
                </button>
            </div>

            <div class="p-6">
                <div id="items-container" class="space-y-4"></div>

                <div class="mt-6 rounded-xl bg-slate-50 border border-slate-200 p-5 flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Estimasi Total Pesanan</p>
                        <p class="text-xs text-slate-400 mt-1">Total berdasarkan jumlah dan harga beli.</p>
                    </div>
                    <h3 id="grand-total" class="text-xl md:text-2xl font-extrabold text-teal-700">
                        Rp 0
                    </h3>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-6 flex gap-3">
            <span class="text-blue-600 text-xl">ⓘ</span>
            <div>
                <p class="text-sm font-bold text-blue-800">Informasi stok</p>
                <p class="text-xs text-blue-700 mt-1">
                    Pembuatan Purchase Order belum menambah stok obat. Stok akan bertambah setelah barang diterima dan transaksi penerimaan disimpan.
                </p>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.purchase.orders.index') }}"
               class="px-5 py-3 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-600 hover:bg-slate-100">
                Batal
            </a>

            <button type="submit" id="submit-button"
                    class="px-6 py-3 rounded-xl bg-teal-600 text-sm font-bold text-white hover:bg-teal-700"
                    {{ $suppliers->isEmpty() || $medicines->isEmpty() ? 'disabled' : '' }}>
                Simpan Purchase Order
            </button>
        </div>
    </form>
</div>

<template id="item-template">
    <div class="item-row border border-slate-200 rounded-xl p-4">
        <div class="flex justify-between items-center mb-4">
            <p class="font-bold text-sm text-slate-700 item-number">Item</p>
            <button type="button" class="remove-item text-xs font-bold text-red-500 hover:text-red-700">
                Hapus
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-5">
                <label class="block text-xs font-semibold text-slate-600 mb-2">Pilih Obat</label>
                <select name="items[__INDEX__][medicine_id]" required
                        class="medicine-select w-full rounded-lg border border-slate-300 px-3 py-3 text-sm focus:border-teal-500 outline-none">
                    <option value="">Pilih obat</option>
                    @foreach($medicines as $medicine)
                        <option value="{{ $medicine->id }}"
                                data-price="{{ $medicine->purchase_price }}"
                                data-unit="{{ $medicine->unit }}">
                            {{ $medicine->name }} (Stok: {{ $medicine->stock }} {{ $medicine->unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-2">Jumlah</label>
                <input type="number" name="items[__INDEX__][quantity]" min="1" value="1" required
                       class="quantity-input w-full rounded-lg border border-slate-300 px-3 py-3 text-sm focus:border-teal-500 outline-none">
            </div>

            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-600 mb-2">Harga Beli / Unit</label>
                <input type="number" name="items[__INDEX__][unit_price]" min="0" step="0.01" value="0" required
                       class="price-input w-full rounded-lg border border-slate-300 px-3 py-3 text-sm focus:border-teal-500 outline-none">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-2">Subtotal</label>
                <div class="line-total rounded-lg bg-slate-50 border border-slate-200 px-3 py-3 text-sm font-bold text-slate-700">
                    Rp 0
                </div>
            </div>

            <div class="md:col-span-12">
                <label class="block text-xs font-semibold text-slate-600 mb-2">Catatan Item</label>
                <input type="text" name="items[__INDEX__][notes]"
                       placeholder="Catatan khusus untuk obat ini (opsional)"
                       class="w-full rounded-lg border border-slate-300 px-3 py-3 text-sm focus:border-teal-500 outline-none">
            </div>
        </div>
    </div>
</template>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('items-container');
    const template = document.getElementById('item-template');
    const addButton = document.getElementById('add-item');
    const grandTotalElement = document.getElementById('grand-total');

    let itemIndex = 0;

    function rupiah(value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
    }

    function updateTotals() {
        let grandTotal = 0;

        container.querySelectorAll('.item-row').forEach(row => {
            const quantity = Number(row.querySelector('.quantity-input').value) || 0;
            const price = Number(row.querySelector('.price-input').value) || 0;
            const total = quantity * price;

            row.querySelector('.line-total').textContent = rupiah(total);
            grandTotal += total;
        });

        grandTotalElement.textContent = rupiah(grandTotal);
        updateMedicineOptions();
    }

    function updateMedicineOptions() {
        const selectedValues = Array.from(
            container.querySelectorAll('.medicine-select')
        ).map(select => select.value).filter(Boolean);

        container.querySelectorAll('.medicine-select').forEach(select => {
            Array.from(select.options).forEach(option => {
                if (!option.value) return;

                option.disabled = selectedValues.includes(option.value)
                    && select.value !== option.value;
            });
        });
    }

    function addItem() {
        const html = template.innerHTML.replaceAll('__INDEX__', itemIndex);
        container.insertAdjacentHTML('beforeend', html);

        const row = container.lastElementChild;
        row.querySelector('.item-number').textContent = 'Item ' + (container.children.length);

        row.querySelector('.medicine-select').addEventListener('change', function () {
            const option = this.options[this.selectedIndex];
            const price = option.dataset.price || 0;

            row.querySelector('.price-input').value = price;
            updateTotals();
        });

        row.querySelector('.quantity-input').addEventListener('input', updateTotals);
        row.querySelector('.price-input').addEventListener('input', updateTotals);

        row.querySelector('.remove-item').addEventListener('click', function () {
            row.remove();

            container.querySelectorAll('.item-row').forEach((item, index) => {
                item.querySelector('.item-number').textContent = 'Item ' + (index + 1);
            });

            updateTotals();
        });

        itemIndex++;
        updateTotals();
    }

    addButton.addEventListener('click', addItem);

    addItem();

    document.getElementById('purchase-form').addEventListener('submit', function (event) {
        if (container.querySelectorAll('.item-row').length === 0) {
            event.preventDefault();
            alert('Tambahkan minimal satu obat ke dalam pesanan.');
        }
    });
});
</script>
@endpush
@endsection
