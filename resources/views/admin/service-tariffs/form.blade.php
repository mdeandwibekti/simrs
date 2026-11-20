<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isEdit ? 'Edit' : 'Tambah' }} Tarif - SIMRS</title>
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

<div class="max-w-3xl mx-auto px-5 py-8">

    <a href="{{ route('admin.service-tariffs.index') }}"
       class="text-teal-700 text-sm">
        ← Kembali ke Master Tarif
    </a>

    <div class="bg-white rounded-2xl shadow-sm p-6 md:p-8 mt-5">

        <h1 class="text-2xl font-bold text-slate-800 mb-2">
            {{ $isEdit ? 'Edit Tarif Layanan' : 'Tambah Tarif Layanan' }}
        </h1>

        <p class="text-slate-500 mb-7">
            Masukkan tarif layanan rumah sakit.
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
                ? route('admin.service-tariffs.update', $tariff)
                : route('admin.service-tariffs.store') }}"
            method="POST"
        >

            @csrf

            @if($isEdit)
                @method('PUT')
            @endif

            <div class="mb-5">
                <label class="label">Kode Tarif *</label>

                <input
                    type="text"
                    name="code"
                    class="field"
                    value="{{ old('code', $tariff->code) }}"
                    placeholder="Contoh: KNS001"
                    required
                >
            </div>

            <div class="mb-5">
                <label class="label">Nama Layanan *</label>

                <input
                    type="text"
                    name="name"
                    class="field"
                    value="{{ old('name', $tariff->name) }}"
                    placeholder="Contoh: Konsultasi Dokter Umum"
                    required
                >
            </div>

            <div class="mb-5">
                <label class="label">Kategori *</label>

                <select name="category" class="field" required>
                    <option value="">Pilih kategori</option>

                    @foreach([
                        'konsultasi',
                        'tindakan',
                        'administrasi',
                        'lainnya'
                    ] as $category)

                        <option value="{{ $category }}"
                            @selected(old('category', $tariff->category) === $category)>
                            {{ ucfirst($category) }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div class="mb-5">
                <label class="label">Harga Layanan (Rp) *</label>

                <input
                    type="number"
                    name="price"
                    min="0"
                    step="0.01"
                    class="field"
                    value="{{ old('price', $tariff->price ?? 0) }}"
                    placeholder="Contoh: 50000"
                    required
                >
            </div>

            <div class="mb-5">
                <label class="label">Status *</label>

                <select name="is_active" class="field" required>
                    <option value="1"
                        @selected((string) old('is_active', $tariff->exists ? (int) $tariff->is_active : 1) === '1')>
                        Aktif
                    </option>

                    <option value="0"
                        @selected((string) old('is_active', $tariff->exists ? (int) $tariff->is_active : 1) === '0')>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="mb-7">
                <label class="label">Deskripsi</label>

                <textarea
                    name="description"
                    rows="4"
                    class="field"
                    placeholder="Keterangan layanan..."
                >{{ old('description', $tariff->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-3">

                <a href="{{ route('admin.service-tariffs.index') }}"
                   class="px-5 py-3 border border-slate-300 rounded-xl">
                    Batal
                </a>

                <button type="submit"
                        class="px-6 py-3 bg-teal-700 hover:bg-teal-800 text-white rounded-xl font-semibold">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Tarif' }}
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>