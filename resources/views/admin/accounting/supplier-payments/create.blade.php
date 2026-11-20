<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Pembayaran Supplier - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

@php
    $rupiah = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
@endphp

<div class="max-w-3xl mx-auto px-5 py-8 md:py-12">

    <a href="{{ route('admin.accounting.supplier-payments.index') }}"
       class="text-sm text-teal-700 hover:underline">
        ← Kembali ke Pembayaran Supplier
    </a>

    <div class="mt-5 mb-6">
        <h1 class="text-2xl font-bold">Catat Pembayaran Supplier</h1>
        <p class="text-sm text-slate-500 mt-1">
            Masukkan pembayaran untuk Purchase Order yang dipilih.
        </p>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 mb-5">
        <h2 class="font-semibold mb-4">Informasi Tagihan</h2>

        <div class="space-y-4 text-sm">
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Nomor Purchase Order</span>
                <span class="font-semibold">{{ $purchaseOrder->po_number }}</span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Supplier</span>
                <span class="font-semibold">{{ $purchaseOrder->supplier->name ?? '-' }}</span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Total Barang Diterima</span>
                <span class="font-semibold">{{ $rupiah($receivedTotal) }}</span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Total Sudah Dibayar</span>
                <span class="font-semibold text-emerald-600">{{ $rupiah($paidTotal) }}</span>
            </div>

            <div class="border-t border-slate-100 pt-4 flex justify-between gap-4">
                <span class="font-semibold">Sisa Kewajiban</span>
                <span class="text-xl font-bold text-orange-600">{{ $rupiah($remainingTotal) }}</span>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.accounting.supplier-payments.store', $purchaseOrder) }}"
          method="POST"
          class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-5">

        @csrf

        <h2 class="font-semibold">Informasi Pembayaran</h2>

        @if($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700">
                <p class="font-semibold mb-2">Pembayaran belum dapat disimpan:</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium mb-2">Jumlah Pembayaran</label>
            <input type="number"
                   name="amount"
                   min="0.01"
                   max="{{ $remainingTotal }}"
                   step="0.01"
                   value="{{ old('amount') }}"
                   placeholder="Masukkan jumlah pembayaran"
                   required
                   class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500">

            <p class="text-xs text-slate-500 mt-2">
                Maksimal pembayaran: {{ $rupiah($remainingTotal) }}
            </p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Metode Pembayaran</label>
            <select name="payment_method"
                    required
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
                <option value="">Pilih metode pembayaran</option>
                <option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer Bank</option>
                <option value="tunai" @selected(old('payment_method') === 'tunai')>Tunai</option>
                <option value="debit" @selected(old('payment_method') === 'debit')>Kartu Debit</option>
                <option value="kartu_kredit" @selected(old('payment_method') === 'kartu_kredit')>Kartu Kredit</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Tanggal Pembayaran</label>
            <input type="date"
                   name="paid_at"
                   value="{{ old('paid_at', now()->toDateString()) }}"
                   required
                   class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Nomor Referensi / Bukti Transfer</label>
            <input type="text"
                   name="reference"
                   value="{{ old('reference') }}"
                   placeholder="Opsional"
                   class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Catatan</label>
            <textarea name="notes"
                      rows="3"
                      placeholder="Catatan pembayaran (opsional)"
                      class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500">{{ old('notes') }}</textarea>
        </div>

        <div class="flex flex-wrap justify-end gap-3 pt-3 border-t border-slate-100">
            <a href="{{ route('admin.accounting.supplier-payments.index') }}"
               class="px-5 py-3 rounded-xl border border-slate-300 text-sm font-medium hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold">
                Simpan Pembayaran
            </button>
        </div>
    </form>
</div>
</body>
</html>
