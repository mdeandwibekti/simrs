<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Triase Pasien IGD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

<main class="max-w-4xl mx-auto p-6">

    <a href="{{ route('perawat_igd.visits.show', $visit) }}"
       class="text-teal-700 font-semibold text-sm">
        ← Kembali ke Detail Pasien
    </a>

    <div class="mt-5 mb-6">
        <h1 class="text-2xl font-bold">Pemeriksaan Triase</h1>
        <p class="text-slate-500">{{ $visit->visit_number }} | {{ $visit->patient->name }}</p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 text-red-700 border border-red-200 rounded-xl p-4 mb-5">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('perawat_igd.visits.triage.store', $visit) }}"
          class="bg-white border border-slate-200 rounded-2xl p-6 space-y-6">
        @csrf

        <section>
            <h2 class="font-bold text-lg mb-4">Kategori Triase</h2>

            <div class="grid sm:grid-cols-2 gap-3">
                @foreach([
                    'merah' => ['Merah', 'Prioritas resusitasi / kondisi kritis', 'bg-red-50 border-red-300'],
                    'kuning' => ['Kuning', 'Prioritas tinggi / darurat', 'bg-amber-50 border-amber-300'],
                    'hijau' => ['Hijau', 'Tidak gawat darurat', 'bg-green-50 border-green-300'],
                    'hitam' => ['Hitam', 'Meninggal / tidak ada tanda kehidupan', 'bg-slate-100 border-slate-400'],
                ] as $value => $item)
                    <label class="flex items-start gap-3 border rounded-xl p-4 cursor-pointer {{ $item[2] }}">
                        <input type="radio" name="triage_level" value="{{ $value }}"
                               required {{ old('triage_level') === $value ? 'checked' : '' }}>
                        <span>
                            <strong>{{ $item[0] }}</strong>
                            <span class="block text-xs mt-1">{{ $item[1] }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            <p class="text-xs text-slate-500 mt-3">
                Kategori harus ditentukan oleh tenaga medis berdasarkan SOP triase rumah sakit.
            </p>
        </section>

        <section class="border-t pt-5">
            <h2 class="font-bold text-lg mb-4">Pemeriksaan ABC dan Kesadaran</h2>

            <div class="grid md:grid-cols-2 gap-4">
                @foreach([
                    'airway' => 'Airway / Jalan Napas',
                    'breathing' => 'Breathing / Pernapasan',
                    'circulation' => 'Circulation / Sirkulasi',
                    'consciousness' => 'Kesadaran',
                ] as $field => $label)
                    <div>
                        <label class="block text-sm font-semibold mb-2">{{ $label }}</label>
                        <input name="{{ $field }}" value="{{ old($field) }}"
                               class="w-full border border-slate-300 rounded-xl p-3"
                               placeholder="Catatan pemeriksaan">
                    </div>
                @endforeach
            </div>
        </section>

        <section class="border-t pt-5">
            <h2 class="font-bold text-lg mb-4">Tanda Vital</h2>

            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-2">Tekanan Darah</label>
                    <input name="blood_pressure" value="{{ old('blood_pressure') }}"
                           placeholder="Contoh: 120/80"
                           class="w-full border rounded-xl p-3">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Nadi (x/menit)</label>
                    <input type="number" name="pulse" min="0" max="300"
                           value="{{ old('pulse') }}" class="w-full border rounded-xl p-3">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Pernapasan (x/menit)</label>
                    <input type="number" name="respiratory_rate" min="0" max="100"
                           value="{{ old('respiratory_rate') }}" class="w-full border rounded-xl p-3">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Suhu (°C)</label>
                    <input type="number" step="0.1" name="temperature" min="25" max="45"
                           value="{{ old('temperature') }}" class="w-full border rounded-xl p-3">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Saturasi Oksigen (%)</label>
                    <input type="number" step="0.01" name="oxygen_saturation" min="0" max="100"
                           value="{{ old('oxygen_saturation') }}" class="w-full border rounded-xl p-3">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Skala Nyeri (0-10)</label>
                    <input type="number" name="pain_scale" min="0" max="10"
                           value="{{ old('pain_scale') }}" class="w-full border rounded-xl p-3">
                </div>
            </div>
        </section>

        <section class="border-t pt-5">
            <label class="block text-sm font-semibold mb-2">Catatan Keluhan / Pemeriksaan</label>
            <textarea name="chief_complaint" rows="3"
                      class="w-full border rounded-xl p-3">{{ old('chief_complaint', $visit->chief_complaint) }}</textarea>

            <label class="block text-sm font-semibold mb-2 mt-4">Catatan Tambahan</label>
            <textarea name="notes" rows="3"
                      class="w-full border rounded-xl p-3">{{ old('notes') }}</textarea>
        </section>

        <button type="submit"
                class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold p-3 rounded-xl">
            Simpan Hasil Triase
        </button>
    </form>

</main>
</body>
</html>
