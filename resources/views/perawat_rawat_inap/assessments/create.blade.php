<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asesmen Awal Keperawatan | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f8fa; }
        .teal-gradient { background: linear-gradient(135deg, #0f766e, #0d9488); }
        input, textarea { outline: none; }
        input:focus, textarea:focus {
            border-color: #0d9488 !important;
            box-shadow: 0 0 0 3px rgba(13,148,136,.1);
        }
    </style>
</head>
<body class="min-h-screen">

@php
    $assessment = $admission->nursingAssessment;
@endphp

<div class="max-w-5xl mx-auto p-5 lg:p-8">

    <div class="mb-6">
        <a href="{{ route('perawat_rawat_inap.patients.show', $admission->id) }}"
           class="text-sm font-semibold text-teal-700 hover:underline">
            ← Kembali ke Detail Pasien
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Asesmen Awal Keperawatan
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Pengkajian awal kondisi pasien rawat inap
        </p>
    </div>

    <!-- IDENTITAS PASIEN -->
    <div class="teal-gradient rounded-2xl p-6 text-white mb-6">
        <p class="text-sm text-teal-100">Pasien Rawat Inap</p>
        <h2 class="text-xl font-bold mt-2">
            {{ $admission->patient->name ?? '-' }}
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4 text-sm">
            <div>
                <p class="text-teal-100 text-xs">Nomor Rawat Inap</p>
                <p class="font-semibold mt-1">{{ $admission->admission_number }}</p>
            </div>
            <div>
                <p class="text-teal-100 text-xs">Kamar</p>
                <p class="font-semibold mt-1">
                    {{ $admission->room->room_name ?? $admission->room->room_number ?? '-' }}
                </p>
            </div>
            <div>
                <p class="text-teal-100 text-xs">Dokter Penanggung Jawab</p>
                <p class="font-semibold mt-1">
                    {{ $admission->attendingDoctor->name ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
            <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('perawat_rawat_inap.assessments.store', $admission->id) }}">
        @csrf

        <!-- TANDA VITAL -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <div class="mb-5">
                <h3 class="font-bold text-gray-800 text-lg">Pemeriksaan Tanda Vital</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Masukkan hasil pengukuran kondisi fisik pasien
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tekanan Darah
                    </label>
                    <input type="text" name="blood_pressure"
                           value="{{ old('blood_pressure', $assessment->blood_pressure ?? '') }}"
                           placeholder="Contoh: 120/80"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                    <p class="text-xs text-gray-400 mt-1">mmHg</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Gula Darah
                    </label>
                    <input type="number" step="0.01" name="blood_sugar"
                           value="{{ old('blood_sugar', $assessment->blood_sugar ?? '') }}"
                           placeholder="Masukkan hasil"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                    <p class="text-xs text-gray-400 mt-1">mg/dL</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Suhu Tubuh
                    </label>
                    <input type="number" step="0.1" name="temperature"
                           value="{{ old('temperature', $assessment->temperature ?? '') }}"
                           placeholder="Contoh: 36.5"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                    <p class="text-xs text-gray-400 mt-1">°C</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Nadi
                    </label>
                    <input type="number" name="pulse"
                           value="{{ old('pulse', $assessment->pulse ?? '') }}"
                           placeholder="Masukkan hasil"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                    <p class="text-xs text-gray-400 mt-1">Kali per menit</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Frekuensi Pernapasan
                    </label>
                    <input type="number" name="respiratory_rate"
                           value="{{ old('respiratory_rate', $assessment->respiratory_rate ?? '') }}"
                           placeholder="Masukkan hasil"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                    <p class="text-xs text-gray-400 mt-1">Kali per menit</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Saturasi Oksigen
                    </label>
                    <input type="number" step="0.01" name="oxygen_saturation"
                           value="{{ old('oxygen_saturation', $assessment->oxygen_saturation ?? '') }}"
                           placeholder="Contoh: 98"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                    <p class="text-xs text-gray-400 mt-1">Persen (%)</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Berat Badan
                    </label>
                    <input type="number" step="0.01" name="weight"
                           value="{{ old('weight', $assessment->weight ?? '') }}"
                           placeholder="Masukkan berat badan"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                    <p class="text-xs text-gray-400 mt-1">Kilogram (kg)</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tinggi Badan
                    </label>
                    <input type="number" step="0.01" name="height"
                           value="{{ old('height', $assessment->height ?? '') }}"
                           placeholder="Masukkan tinggi badan"
                           class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
                    <p class="text-xs text-gray-400 mt-1">Sentimeter (cm)</p>
                </div>

            </div>
        </div>

        <!-- PENGKAJIAN -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <h3 class="font-bold text-gray-800 text-lg mb-1">
                Pengkajian Keperawatan
            </h3>
            <p class="text-sm text-gray-500 mb-5">
                Dokumentasikan keluhan dan hasil pengkajian kondisi pasien
            </p>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Keluhan Pasien
                </label>
                <textarea name="complaint" rows="3"
                          placeholder="Tuliskan keluhan yang disampaikan pasien..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">{{ old('complaint', $assessment->complaint ?? '') }}</textarea>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Hasil Pengkajian Keperawatan
                    <span class="text-red-500">*</span>
                </label>
                <textarea name="nursing_assessment" rows="6" required
                          placeholder="Tuliskan hasil pengkajian kondisi pasien, misalnya keadaan umum, kesadaran, kondisi fisik, dan temuan keperawatan..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">{{ old('nursing_assessment', $assessment->nursing_assessment ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Catatan Tambahan Perawat
                </label>
                <textarea name="notes" rows="3"
                          placeholder="Catatan tambahan jika diperlukan..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">{{ old('notes', $assessment->notes ?? '') }}</textarea>
            </div>
        </div>

        <!-- ACTION -->
        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('perawat_rawat_inap.patients.show', $admission->id) }}"
               class="px-5 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 text-sm font-semibold hover:bg-gray-50">
                Batal
            </a>

            <button type="submit"
                    class="px-6 py-3 rounded-xl teal-gradient text-white text-sm font-semibold hover:opacity-90">
                {{ $assessment ? 'Perbarui Asesmen' : 'Simpan Asesmen' }}
            </button>
        </div>

    </form>

    <footer class="text-center text-xs text-gray-400 mt-8">
        SIMRS - Sistem Informasi Manajemen Rumah Sakit
    </footer>

</div>
</body>
</html>
