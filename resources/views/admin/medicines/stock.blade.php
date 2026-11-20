
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Obat - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

<div class="max-w-7xl mx-auto px-5 py-8">

    <div class="mb-7">
        <a href="{{ route('admin.medicines.index') }}"
           class="text-sm text-teal-700 hover:underline">
            ← Kembali ke Master Obat
        </a>

        <h1 class="text-3xl font-bold text-slate-800 mt-3">
            Inventory Obat
        </h1>

        <p class="text-slate-500 mt-1">
            Kelola stok masuk, stok keluar, dan penyesuaian persediaan obat.
        </p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-800 p-4 rounded-xl mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm p-6 mb-7">

        <h2 class="text-xl font-bold text-slate-800 mb-5">
            Catat Perubahan Stok
        </h2>

        <form action="{{ route('admin.medicines.stock.store') }}"
              method="POST">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block font-semibold text-slate-700 mb-2">
                        Pilih Obat
                    </label>

                    <select name="medicine_id"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3"
                            required>
                        <option value="">Pilih obat</option>

                        @foreach($medicines as $medicine)
                            <option value="{{ $medicine->id }}"
                                @selected(old('medicine_id') == $medicine->id)>
                                {{ $medicine->code }} - {{ $medicine->name }}
                                (Stok: {{ $medicine->stock }} {{ $medicine->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-2">
                        Jenis Perubahan
                    </label>

                    <select name="type"
                            id="type"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3"
                            required>
                        <option value="masuk" @selected(old('type') === 'masuk')>
                            Stok Masuk
                        </option>

                        <option value="keluar" @selected(old('type') === 'keluar')>
                            Stok Keluar
                        </option>

                        <option value="penyesuaian" @selected(old('type') === 'penyesuaian')>
                            Penyesuaian Stok
                        </option>
                    </select>
                </div>

                <div id="quantityField">
                    <label class="block font-semibold text-slate-700 mb-2">
                        Jumlah
                    </label>

                    <input type="number"
                           name="quantity"
                           min="1"
                           value="{{ old('quantity') }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3"
                           placeholder="Masukkan jumlah">
                </div>

                <div id="targetField" class="hidden">
                    <label class="block font-semibold text-slate-700 mb-2">
                        Jumlah Stok Fisik
                    </label>

                    <input type="number"
                           name="stock_target"
                           min="0"
                           value="{{ old('stock_target') }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3"
                           placeholder="Masukkan jumlah stok fisik">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-2">
                        Nomor Referensi
                    </label>

                    <input type="text"
                           name="reference"
                           value="{{ old('reference') }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3"
                           placeholder="Contoh: REF-OBAT-001">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-2">
                        Keterangan / Alasan
                    </label>

                    <textarea name="notes"
                              rows="3"
                              class="w-full border border-slate-300 rounded-xl px-4 py-3"
                              placeholder="Jelaskan alasan perubahan stok..."
                              required>{{ old('notes') }}</textarea>
                </div>

            </div>

            <div class="flex justify-end mt-6">
                <button type="submit"
                        class="bg-teal-700 hover:bg-teal-800 text-white px-6 py-3 rounded-xl font-semibold">
                    Simpan Perubahan Stok
                </button>
            </div>

        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-800">
                Riwayat Pergerakan Stok
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Catatan perubahan stok obat yang telah dilakukan.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Obat</th>
                        <th class="p-4">Jenis</th>
                        <th class="p-4">Jumlah</th>
                        <th class="p-4">Stok Sebelum</th>
                        <th class="p-4">Stok Sesudah</th>
                        <th class="p-4">Petugas</th>
                        <th class="p-4">Referensi / Keterangan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($movements as $movement)

                        <tr class="hover:bg-slate-50">

                            <td class="p-4 whitespace-nowrap">
                                {{ $movement->created_at->format('d-m-Y H:i') }}
                            </td>

                            <td class="p-4">
                                <div class="font-semibold text-slate-800">
                                    {{ $movement->medicine->name ?? 'Obat dihapus' }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ $movement->medicine->code ?? '-' }}
                                </div>
                            </td>

                            <td class="p-4">
                                @if($movement->type === 'masuk')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                        Masuk
                                    </span>
                                @elseif($movement->type === 'keluar')
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                        Keluar
                                    </span>
                                @else
                                    <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full">
                                        Penyesuaian
                                    </span>
                                @endif
                            </td>

                            <td class="p-4 font-semibold">
                                {{ $movement->quantity }}
                            </td>

                            <td class="p-4">
                                {{ $movement->stock_before }}
                            </td>

                            <td class="p-4 font-semibold">
                                {{ $movement->stock_after }}
                            </td>

                            <td class="p-4">
                                {{ $movement->user->name ?? 'Tidak diketahui' }}
                            </td>

                            <td class="p-4 min-w-48">
                                <div>{{ $movement->reference ?? '-' }}</div>
                                <div class="text-xs text-slate-500 mt-1">
                                    {{ $movement->notes }}
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8"
                                class="p-8 text-center text-slate-500">
                                Belum ada riwayat pergerakan stok.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-5">
            {{ $movements->links() }}
        </div>

    </div>

</div>

<script>
    const typeSelect = document.getElementById('type');
    const quantityField = document.getElementById('quantityField');
    const targetField = document.getElementById('targetField');

    const quantityInput = quantityField.querySelector('input');
    const targetInput = targetField.querySelector('input');

    function updateStockFields() {
        const isAdjustment = typeSelect.value === 'penyesuaian';

        quantityField.classList.toggle('hidden', isAdjustment);
        targetField.classList.toggle('hidden', !isAdjustment);

        quantityInput.required = !isAdjustment;
        targetInput.required = isAdjustment;
    }

    typeSelect.addEventListener('change', updateStockFields);

    updateStockFields();
</script>

</body>
</html>
