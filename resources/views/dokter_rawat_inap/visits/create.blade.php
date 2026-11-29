<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Visite Dokter | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

<div class="max-w-5xl mx-auto px-5 py-8">

    <div class="mb-7">
        <p class="text-xs font-bold tracking-widest text-teal-700 mb-2">
            SIMRS | DOKTER RAWAT INAP
        </p>
        <h1 class="text-3xl font-bold">Formulir Visite Dokter</h1>
        <p class="text-sm text-slate-500 mt-2">
            Dokumentasikan hasil pemeriksaan dan instruksi medis pasien.
        </p>
    </div>

    <a href="{{ route('dokter_rawat_inap.patients.show', $admission->id) }}"
       class="inline-block mb-5 text-sm font-semibold text-teal-700 hover:underline">
        ← Kembali ke detail pasien
    </a>

    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Informasi Pasien -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
        <h2 class="font-bold text-lg mb-5">Informasi Pasien</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
            <div>
                <p class="text-slate-500 mb-1">Nama Pasien</p>
                <p class="font-semibold">{{ $admission->patient->name ?? '-' }}</p>
            </div>

            <div>
                <p class="text-slate-500 mb-1">Nomor Rawat Inap</p>
                <p class="font-semibold">{{ $admission->admission_number }}</p>
            </div>

            <div>
                <p class="text-slate-500 mb-1">Kamar</p>
                <p class="font-semibold">
                    {{ $admission->room->room_number ?? '-' }}
                    / Tempat Tidur {{ $admission->bed->bed_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-slate-500 mb-1">Diagnosis Penerimaan</p>
                <p class="font-semibold">{{ $admission->diagnosis ?: '-' }}</p>
            </div>
        </div>
    </section>

    <!-- Form Visite -->
    <form method="POST"
          action="{{ route('dokter_rawat_inap.visits.store', $admission->id) }}"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

        @csrf

        <h2 class="text-lg font-bold mb-5">Dokumentasi Pemeriksaan Medis</h2>

        <div class="mb-6">
            <label for="visited_at" class="block text-sm font-semibold mb-2">
                Tanggal dan Waktu Visite <span class="text-red-500">*</span>
            </label>

            <input type="datetime-local"
                   name="visited_at"
                   id="visited_at"
                   required
                   value="{{ old('visited_at', now()->format('Y-m-d\TH:i')) }}"
                   class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
        </div>

        <div class="space-y-5">

            <div>
                <label for="subjective" class="block text-sm font-semibold mb-2">
                    Subjektif (S)
                </label>
                <p class="text-xs text-slate-500 mb-2">
                    Keluhan pasien, gejala yang dirasakan, dan perkembangan kondisi menurut pasien.
                </p>
                <textarea name="subjective" id="subjective" rows="3"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100"
                          placeholder="Contoh: Pasien mengeluh nyeri pada bagian perut...">{{ old('subjective') }}</textarea>
            </div>

            <div>
                <label for="objective" class="block text-sm font-semibold mb-2">
                    Objektif (O)
                </label>
                <p class="text-xs text-slate-500 mb-2">
                    Hasil pemeriksaan fisik, tanda vital, dan temuan klinis.
                </p>
                <textarea name="objective" id="objective" rows="3"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100"
                          placeholder="Contoh: Kesadaran compos mentis, tekanan darah...">{{ old('objective') }}</textarea>
            </div>

            <div>
                <label for="medical_assessment" class="block text-sm font-semibold mb-2">
                    Evaluasi Medis <span class="text-red-500">*</span>
                </label>
                <p class="text-xs text-slate-500 mb-2">
                    Penilaian dokter terhadap kondisi pasien berdasarkan hasil pemeriksaan.
                </p>
                <textarea name="medical_assessment" id="medical_assessment" rows="4"
                          required
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100"
                          placeholder="Tuliskan hasil evaluasi medis pasien...">{{ old('medical_assessment') }}</textarea>
            </div>

            <div>
                <label for="diagnosis" class="block text-sm font-semibold mb-2">
                    Diagnosis
                </label>
                <textarea name="diagnosis" id="diagnosis" rows="2"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100"
                          placeholder="Tuliskan diagnosis atau perubahan diagnosis...">{{ old('diagnosis') }}</textarea>
            </div>

            <div>
                <label for="medical_instructions" class="block text-sm font-semibold mb-2">
                    Instruksi Medis
                </label>
                <p class="text-xs text-slate-500 mb-2">
                    Instruksi untuk perawat atau tenaga kesehatan terkait penanganan pasien.
                </p>
                <textarea name="medical_instructions" id="medical_instructions" rows="4"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100"
                          placeholder="Tuliskan instruksi medis, pemantauan, atau tindakan yang diperlukan...">{{ old('medical_instructions') }}</textarea>
            </div>

            <div>
                <label for="treatment_plan" class="block text-sm font-semibold mb-2">
                    Rencana Terapi dan Tindak Lanjut
                </label>
                <textarea name="treatment_plan" id="treatment_plan" rows="4"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100"
                          placeholder="Tuliskan rencana terapi, pemeriksaan lanjutan, atau evaluasi berikutnya...">{{ old('treatment_plan') }}</textarea>
            </div>

            <div>
                <label for="notes" class="block text-sm font-semibold mb-2">
                    Catatan Tambahan
                </label>
                <textarea name="notes" id="notes" rows="3"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100"
                          placeholder="Catatan tambahan jika diperlukan...">{{ old('notes') }}</textarea>
            </div>

        </div>

        <div class="flex flex-wrap justify-end gap-3 mt-8 pt-6 border-t border-slate-100">
            <a href="{{ route('dokter_rawat_inap.patients.show', $admission->id) }}"
               class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    onclick="return confirm('Apakah hasil visite dokter sudah benar dan siap disimpan?')"
                    class="rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-800">
                Simpan Hasil Visite
            </button>
        </div>

    </form>

</div>

</body>
</html>
