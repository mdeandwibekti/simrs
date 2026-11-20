<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isEdit ? 'Edit' : 'Tambah' }} Obat - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .field {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 11px 13px;
            background: white;
        }

        .field:focus {
            outline: none;
            border-color: #0f766e;
            box-shadow: 0 0 0 3px rgba(15,118,110,.1);
        }

        .label {
            display: block;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }
    </style>
</head>

<body class="bg-slate-100 min-h-screen">

<div class="max-w-4xl mx-auto px-5 py-8">

    <a href="{{ route('admin.medicines.index') }}"
       class="text-teal-700 text-sm">
        ← Kembali ke Master Obat
    </a>

    <div class="bg-white rounded-2xl shadow-sm p-6 md:p-8 mt-5">

        <h1 class="text-2xl font-bold text-slate-800 mb-2">
            {{ $isEdit ? 'Edit Data Obat' : 'Tambah Obat Baru' }}
        </h1>

        <p class="text-slate-500 mb-7">
            Masukkan informasi obat dengan benar.
        </p>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ $isEdit
                ? route('admin.medicines.update', $medicine)
                : route('admin.medicines.store') }}"
            method="POST"
        >

            @csrf

            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="label">Kode Obat *</label>
                    <input
                        type="text"
                        name="code"
                        class="field"
                        value="{{ old('code', $medicine->code) }}"
                        placeholder="Contoh: OBT001"
                        required
                    >
                </div>

                <div>
                    <label class="label">Nama Obat *</label>
                    <input
                        type="text"
                        name="name"
                        class="field"
                        value="{{ old('name', $medicine->name) }}"
                        placeholder="Nama obat"
                        required
                    >
                </div>

                <div>
                    <label class="label">Kategori</label>
                    <input
                        type="text"
                        name="category"
                        class="field"
                        value="{{ old('category', $medicine->category) }}"
                        placeholder="Contoh: Antibiotik"
                    >
                </div>

                <div>
                    <label class="label">Satuan *</label>
                    <select name="unit" class="field" required>
                        <option value="">Pilih satuan</option>
                        @foreach(['tablet', 'kapsul', 'botol', 'strip', 'tube', 'ampul', 'vial', 'sachet', 'pcs'] as $unit)
                            <option value="{{ $unit }}"
                                @selected(old('unit', $medicine->unit) === $unit)>
                                {{ ucfirst($unit) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @if(!$isEdit)
                    <div>
                        <label class="label">Stok Awal *</label>
                        <input
                            type="number"
                            name="stock"
                            min="0"
                            value="{{ old('stock', 0) }}"
                            class="field"
                            required
                        >
                    </div>
                @else
                    <div>
                        <label class="label">Stok Saat Ini</label>
                        <input
                            type="number"
                            value="{{ $medicine->stock }}"
                            class="field bg-slate-100"
                            disabled
                        >
                        <p class="text-xs text-slate-500 mt-1">
                            Stok tidak dapat diedit melalui form ini.
                        </p>
                    </div>
                @endif

                <div>
                    <label class="label">Batas Minimum Stok *</label>
                    <input
                        type="number"
                        name="minimum_stock"
                        min="0"
                        value="{{ old('minimum_stock', $medicine->minimum_stock ?? 0) }}"
                        class="field"
                        required
                    >
                </div>

                <div>
                    <label class="label">Harga Beli *</label>
                    <input
                        type="number"
                        name="purchase_price"
                        min="0"
                        step="0.01"
                        value="{{ old('purchase_price', $medicine->purchase_price ?? 0) }}"
                        class="field"
                        required
                    >
                </div>

                <div>
                    <label class="label">Harga Jual *</label>
                    <input
                        type="number"
                        name="selling_price"
                        min="0"
                        step="0.01"
                        value="{{ old('selling_price', $medicine->selling_price ?? 0) }}"
                        class="field"
                        required
                    >
                </div>

                <div>
                    <label class="label">Tanggal Kedaluwarsa</label>
                    <input
                        type="date"
                        name="expiry_date"
                        value="{{ old('expiry_date', $medicine->expiry_date?->format('Y-m-d')) }}"
                        class="field"
                    >
                </div>

                <div>
                    <label class="label">Status Obat *</label>
                    <select name="is_active" class="field" required>
                        <option value="1"
                            @selected((string) old('is_active', $medicine->exists ? (int) $medicine->is_active : 1) === '1')>
                            Aktif
                        </option>
                        <option value="0"
                            @selected((string) old('is_active', $medicine->exists ? (int) $medicine->is_active : 1) === '0')>
                            Nonaktif
                        </option>
                    </select>
                </div>

            </div>

            <div class="mt-5">
                <label class="label">Keterangan</label>
                <textarea
                    name="description"
                    rows="4"
                    class="field"
                    placeholder="Keterangan tambahan obat..."
                >{{ old('description', $medicine->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 mt-8">

                <a href="{{ route('admin.medicines.index') }}"
                   class="px-5 py-3 border border-slate-300 rounded-xl">
                    Batal
                </a>

                <button type="submit"
                        class="px-6 py-3 bg-teal-700 hover:bg-teal-800 text-white rounded-xl font-semibold">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Obat' }}
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>