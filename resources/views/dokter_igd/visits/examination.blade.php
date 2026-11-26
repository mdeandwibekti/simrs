<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemeriksaan Dokter IGD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">

<nav class="bg-white border-b px-6 py-4">
    <div class="max-w-5xl mx-auto flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-teal-700">SIMRS</h1>
            <p class="text-sm text-slate-500">Pemeriksaan Dokter IGD</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="px-4 py-2 rounded-xl bg-red-50 text-red-600 text-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<main class="max-w-5xl mx-auto px-6 py-8">

    <a href="{{ route('dokter_igd.visits.show', $visit->id) }}"
       class="text-teal-700 text-sm font-semibold">
        ← Kembali ke Detail Pasien
    </a>

    <div class="mt-5 bg-white border rounded-2xl p-6">
        <h2 class="text-2xl font-bold text-slate-800">Form Pemeriksaan Dokter</h2>
        <p class="text-slate-500 mt-1">
            {{ $visit->patient->name }} |
            {{ $visit->visit_number }}
        </p>
    </div>

    @if($errors->any())
        <div class="mt-5 p-4 rounded-xl bg-red-50 text-red-700">
            <p class="font-semibold mb-2">Periksa kembali isian berikut:</p>
            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('dokter_igd.visits.examination.store', $visit->id) }}"
          class="mt-6 space-y-6">
        @csrf

        <section class="bg-white border rounded-2xl p-6">
            <h3 class="font-bold text-lg mb-4">Informasi Pasien</h3>

            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-slate-500">Nama</p>
                    <p class="font-semibold">{{ $visit->patient->name }}</p>
                </div>
                <div>
                    <p class="text-slate-500">NIK</p>
                    <p class="font-semibold">{{ $visit->patient->nik }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Keluhan utama</p>
                    <p class="font-semibold">{{ $visit->chief_complaint }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Kategori triase</p>
                    <p class="font-semibold">{{ ucfirst($visit->triage_level ?? '-') }}</p>
                </div>
            </div>
        </section>

        <section class="bg-white border rounded-2xl p-6">
            <h3 class="font-bold text-lg mb-4">Hasil Pemeriksaan</h3>

            <label class="block text-sm font-semibold mb-2">
                Pemeriksaan dokter *
            </label>
            <textarea name="doctor_assessment" rows="5" required
                class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-teal-500 focus:outline-none"
                placeholder="Tuliskan hasil anamnesis dan pemeriksaan fisik...">{{ old('doctor_assessment', $visit->doctor_assessment) }}</textarea>

            <label class="block text-sm font-semibold mt-5 mb-2">
                Diagnosis *
            </label>
            <textarea name="diagnosis" rows="3" required
                class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-teal-500 focus:outline-none"
                placeholder="Tuliskan diagnosis dokter...">{{ old('diagnosis', $visit->diagnosis) }}</textarea>

            <label class="block text-sm font-semibold mt-5 mb-2">
                Catatan dokter
            </label>
            <textarea name="doctor_notes" rows="3"
                class="w-full border border-slate-300 rounded-xl p-3 focus:ring-2 focus:ring-teal-500 focus:outline-none"
                placeholder="Catatan tambahan...">{{ old('doctor_notes', $visit->doctor_notes) }}</textarea>
        </section>

        <section class="bg-white border rounded-2xl p-6">
            <h3 class="font-bold text-lg mb-2">Tindakan Medis</h3>
            <p class="text-sm text-slate-500 mb-5">
                Isi jika ada tindakan yang perlu dicatat. Kolom harga belum diaktifkan pada tahap ini.
            </p>

            <label class="block text-sm font-semibold mb-2">
                Jenis tindakan
            </label>
            <select name="treatments[0][treatment_type]"
                class="w-full border border-slate-300 rounded-xl p-3 mb-4">
                <option value="">Pilih jenis tindakan</option>
                <option value="tindakan_medis" @selected(old('treatments.0.treatment_type') === 'tindakan_medis')>Tindakan medis</option>
                <option value="prosedur" @selected(old('treatments.0.treatment_type') === 'prosedur')>Prosedur</option>
                <option value="obat" @selected(old('treatments.0.treatment_type') === 'obat')>Obat</option>
                <option value="pemeriksaan_penunjang" @selected(old('treatments.0.treatment_type') === 'pemeriksaan_penunjang')>Pemeriksaan penunjang</option>
            </select>

            <label class="block text-sm font-semibold mb-2">
                Nama tindakan / obat
            </label>
            <input type="text" name="treatments[0][treatment_name]"
                value="{{ old('treatments.0.treatment_name') }}"
                class="w-full border border-slate-300 rounded-xl p-3 mb-4"
                placeholder="Contoh: Pemasangan infus">

            <label class="block text-sm font-semibold mb-2">
                Jumlah
            </label>
            <input type="number" name="treatments[0][quantity]"
                min="1" value="{{ old('treatments.0.quantity', 1) }}"
                class="w-full border border-slate-300 rounded-xl p-3 mb-4">

            <label class="block text-sm font-semibold mb-2">
                Keterangan tindakan
            </label>
            <textarea name="treatments[0][description]" rows="3"
                class="w-full border border-slate-300 rounded-xl p-3"
                placeholder="Keterangan tambahan...">{{ old('treatments.0.description') }}</textarea>
        </section>

        <section class="bg-white border rounded-2xl p-6">
            <h3 class="font-bold text-lg mb-2">Tindak Lanjut Pasien</h3>
            <p class="text-sm text-slate-500 mb-4">
                Kosongkan jika pemeriksaan masih berlangsung. Pilih keputusan akhir hanya setelah ditetapkan dokter.
            </p>

            <label class="block text-sm font-semibold mb-2">
                Keputusan tindak lanjut
            </label>

            <select name="disposition"
                class="w-full border border-slate-300 rounded-xl p-3">
                <option value="">Pemeriksaan masih berlangsung</option>
                <option value="pulang" @selected(old('disposition') === 'pulang')>Pulang</option>
                <option value="rawat_inap" @selected(old('disposition') === 'rawat_inap')>Rawat inap</option>
                <option value="dirujuk" @selected(old('disposition') === 'dirujuk')>Dirujuk</option>
            </select>
        </section>

        <div class="flex flex-wrap gap-3">
            <button type="submit"
                class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-xl font-semibold">
                Simpan Pemeriksaan
            </button>

            <a href="{{ route('dokter_igd.visits.show', $visit->id) }}"
               class="bg-white border border-slate-300 text-slate-700 px-6 py-3 rounded-xl font-semibold">
                Batal
            </a>
        </div>
    </form>

</main>
</body>
</html>
