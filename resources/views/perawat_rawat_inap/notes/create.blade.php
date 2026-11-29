<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan SOAP | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f8fa;
        }
        .teal-gradient {
            background: linear-gradient(135deg, #0f766e, #0d9488);
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #0d9488 !important;
            box-shadow: 0 0 0 3px rgba(13,148,136,.1);
        }
    </style>
</head>
<body class="min-h-screen">

<div class="max-w-5xl mx-auto p-5 lg:p-8">

    <div class="mb-6">
        <a href="{{ route('perawat_rawat_inap.patients.show', $admission->id) }}"
           class="text-sm font-semibold text-teal-700 hover:underline">
            ← Kembali ke Detail Pasien
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Catatan Perkembangan Keperawatan
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Dokumentasi perkembangan pasien menggunakan metode SOAP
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
                <p class="text-xs text-teal-100">Nomor Rawat Inap</p>
                <p class="font-semibold mt-1">
                    {{ $admission->admission_number }}
                </p>
            </div>

            <div>
                <p class="text-xs text-teal-100">Kamar / Bed</p>
                <p class="font-semibold mt-1">
                    {{ $admission->room->room_name ?? $admission->room->room_number ?? '-' }}
                    / {{ $admission->bed->bed_number ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-teal-100">Dokter Penanggung Jawab</p>
                <p class="font-semibold mt-1">
                    {{ $admission->attendingDoctor->name ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    
    <!-- INSTRUKSI DOKTER TERBARU -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">

        <h3 class="font-bold text-gray-800 text-lg">
            Instruksi Medis Terbaru
        </h3>

        <p class="text-sm text-gray-500 mt-1 mb-5">
            Perhatikan instruksi dokter sebelum melakukan dokumentasi keperawatan.
        </p>

        @php
            $latestDoctorVisit = $admission->doctorVisits->first();
        @endphp

        @if($latestDoctorVisit)

            <div class="bg-blue-50 rounded-xl p-5">

                <p class="font-bold text-blue-900">
                    {{ $latestDoctorVisit->doctor->name ?? 'Dokter' }}
                </p>

                <p class="text-xs text-blue-700 mt-1">
                    Waktu visite:
                    {{ $latestDoctorVisit->visited_at?->format('d/m/Y H:i') ?? '-' }}
                </p>

                <div class="mt-4">
                    <p class="text-sm font-semibold text-blue-900">
                        Instruksi Medis
                    </p>

                    <p class="text-sm text-blue-800 mt-2 whitespace-pre-line">
                        {{ $latestDoctorVisit->medical_instructions ?: 'Tidak ada instruksi medis.' }}
                    </p>
                </div>

                <div class="mt-4">
                    <p class="text-sm font-semibold text-blue-900">
                        Rencana Terapi
                    </p>

                    <p class="text-sm text-blue-800 mt-2 whitespace-pre-line">
                        {{ $latestDoctorVisit->treatment_plan ?: '-' }}
                    </p>
                </div>

            </div>

        @else

            <div class="bg-orange-50 rounded-xl p-4 text-sm text-orange-800">
                Belum ada instruksi medis dari dokter yang tercatat.
            </div>

        @endif

    </div>


    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">
            <p class="font-semibold mb-2">Periksa kembali isian berikut:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('perawat_rawat_inap.notes.store', $admission->id) }}">
        @csrf

        <!-- WAKTU PENCATATAN -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <h3 class="font-bold text-gray-800 mb-4">
                Waktu Dokumentasi
            </h3>

            <div class="max-w-md">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Tanggal dan Waktu Pencatatan
                    <span class="text-red-500">*</span>
                </label>

                <input type="datetime-local"
                       name="recorded_at"
                       value="{{ old('recorded_at', now()->format('Y-m-d\TH:i')) }}"
                       required
                       class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <!-- SOAP -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">

            <h3 class="font-bold text-gray-800 text-lg">
                Dokumentasi SOAP
            </h3>

            <p class="text-sm text-gray-500 mt-1 mb-6">
                Catat kondisi pasien berdasarkan pengkajian dan tindakan yang dilakukan.
            </p>

            <!-- SUBJECTIVE -->
            <div class="mb-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold">
                        S
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">Subjective</h4>
                        <p class="text-xs text-gray-400">Keluhan atau pernyataan pasien</p>
                    </div>
                </div>

                <textarea name="subjective" rows="4"
                          placeholder="Tuliskan keluhan yang disampaikan pasien, misalnya pasien mengatakan masih merasa nyeri..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">{{ old('subjective') }}</textarea>
            </div>

            <!-- OBJECTIVE -->
            <div class="mb-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center font-bold">
                        O
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">Objective</h4>
                        <p class="text-xs text-gray-400">Hasil pengamatan dan pemeriksaan objektif</p>
                    </div>
                </div>

                <textarea name="objective" rows="4"
                          placeholder="Tuliskan hasil observasi, tanda vital, keadaan umum, dan temuan pemeriksaan..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">{{ old('objective') }}</textarea>
            </div>

            <!-- ASSESSMENT -->
            <div class="mb-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-700 flex items-center justify-center font-bold">
                        A
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">
                            Assessment <span class="text-red-500">*</span>
                        </h4>
                        <p class="text-xs text-gray-400">Analisis atau masalah keperawatan</p>
                    </div>
                </div>

                <textarea name="assessment" rows="4" required
                          placeholder="Tuliskan hasil analisis keperawatan berdasarkan data subjektif dan objektif..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">{{ old('assessment') }}</textarea>
            </div>

            <!-- PLAN -->
            <div class="mb-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-green-700 flex items-center justify-center font-bold">
                        P
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">
                            Plan <span class="text-red-500">*</span>
                        </h4>
                        <p class="text-xs text-gray-400">Rencana tindakan keperawatan selanjutnya</p>
                    </div>
                </div>

                <textarea name="plan" rows="4" required
                          placeholder="Tuliskan rencana pemantauan, tindakan keperawatan, edukasi, dan tindak lanjut..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">{{ old('plan') }}</textarea>
            </div>

            <!-- INTERVENTION -->
            <div>
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center">
                        <span class="font-bold">I</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">Intervensi / Implementasi</h4>
                        <p class="text-xs text-gray-400">Tindakan yang sudah dilakukan perawat</p>
                    </div>
                </div>

                <textarea name="intervention" rows="4"
                          placeholder="Tuliskan tindakan yang telah dilakukan dan respons pasien..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">{{ old('intervention') }}</textarea>
            </div>
        </div>

        <!-- CATATAN TAMBAHAN -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <h3 class="font-bold text-gray-800 mb-3">
                Catatan Tambahan
            </h3>

            <textarea name="notes" rows="3"
                      placeholder="Informasi tambahan jika diperlukan..."
                      class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm">{{ old('notes') }}</textarea>
        </div>

        <!-- ACTION -->
        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('perawat_rawat_inap.patients.show', $admission->id) }}"
               class="px-5 py-3 rounded-xl border border-gray-200 bg-white text-gray-600 text-sm font-semibold hover:bg-gray-50">
                Batal
            </a>

            <button type="submit"
                    class="px-6 py-3 rounded-xl teal-gradient text-white text-sm font-semibold hover:opacity-90">
                Simpan Catatan SOAP
            </button>
        </div>
    </form>

    <footer class="text-center text-xs text-gray-400 mt-8">
        SIMRS - Sistem Informasi Manajemen Rumah Sakit
    </footer>

</div>
</body>
</html>
