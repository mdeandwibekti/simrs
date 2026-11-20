<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Biaya Operasional - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

@php
    $categories = [
        'listrik_air' => 'Listrik dan Air',
        'internet_telepon' => 'Internet dan Telepon',
        'pemeliharaan' => 'Pemeliharaan',
        'peralatan' => 'Peralatan',
        'kebersihan_keamanan' => 'Kebersihan dan Keamanan',
        'transportasi' => 'Transportasi',
        'administrasi' => 'Administrasi',
        'lainnya' => 'Lainnya',
    ];
@endphp

<div class="max-w-3xl mx-auto px-5 py-10">
    <a href="{{ route('admin.accounting.operational-expenses.index') }}"
       class="text-sm text-teal-700 hover:underline">
        ← Kembali ke Biaya Operasional
    </a>

    <div class="mt-5 mb-6">
        <h1 class="text-2xl font-bold">Edit Biaya Operasional</h1>
        <p class="text-sm text-slate-500 mt-1">
            Nomor transaksi: {{ $operationalExpense->expense_number }}
        </p>
    </div>

    <form action="{{ route('admin.accounting.operational-expenses.update', $operationalExpense) }}"
          method="POST"
          class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-5">
        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label class="block text-sm font-medium mb-2">Kategori</label>
            <select name="category" required
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white">
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}"
                        @selected(old('category', $operationalExpense->category) === $key)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Nama Pengeluaran</label>
            <input type="text" name="description"
                   value="{{ old('description', $operationalExpense->description) }}"
                   required maxlength="255"
                   class="w-full border border-slate-300 rounded-xl px-4 py-3">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Jumlah Pengeluaran (Rp)</label>
            <input type="number" name="amount"
                   value="{{ old('amount', $operationalExpense->amount) }}"
                   min="0.01" step="0.01" required
                   class="w-full border border-slate-300 rounded-xl px-4 py-3">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium mb-2">Metode Pembayaran</label>
                <select name="payment_method" required
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white">
                    <option value="tunai" @selected(old('payment_method', $operationalExpense->payment_method) === 'tunai')>Tunai</option>
                    <option value="transfer" @selected(old('payment_method', $operationalExpense->payment_method) === 'transfer')>Transfer Bank</option>
                    <option value="debit" @selected(old('payment_method', $operationalExpense->payment_method) === 'debit')>Kartu Debit</option>
                    <option value="kartu_kredit" @selected(old('payment_method', $operationalExpense->payment_method) === 'kartu_kredit')>Kartu Kredit</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Pengeluaran</label>
                <input type="date" name="expense_date"
                       value="{{ old('expense_date', $operationalExpense->expense_date?->format('Y-m-d')) }}"
                       required
                       class="w-full border border-slate-300 rounded-xl px-4 py-3">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Nomor Referensi / Bukti</label>
            <input type="text" name="reference"
                   value="{{ old('reference', $operationalExpense->reference) }}"
                   class="w-full border border-slate-300 rounded-xl px-4 py-3">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Catatan</label>
            <textarea name="notes" rows="3"
                      class="w-full border border-slate-300 rounded-xl px-4 py-3">{{ old('notes', $operationalExpense->notes) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.accounting.operational-expenses.index') }}"
               class="px-5 py-3 rounded-xl border border-slate-300 text-sm">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

</body>
</html>
