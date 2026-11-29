<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pasien Rawat Inap | SIMRS</title>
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
    </style>
</head>
<body class="min-h-screen">

<div class="max-w-7xl mx-auto p-5 lg:p-8">

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-6 text-sm">
            {{ session('success') }}
        </div>
    @endif
    
    <!-- HEADER -->
    <div class="flex flex-wrap justify-between items-center gap-4 mb-7">
        <div>
            <a href="{{ route('perawat_rawat_inap.dashboard') }}"
               class="text-sm text-teal-700 font-semibold hover:underline">
                ← Kembali ke Dashboard
            </a>

            <h1 class="text-2xl font-bold text-gray-800 mt-3">
                Detail Pasien Rawat Inap
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Informasi pasien dan dokumentasi pelayanan keperawatan
            </p>
        </div>

        <span class="px-4 py-2 rounded-full bg-green-50 text-green-700 text-sm font-semibold">
            {{ ucfirst(str_replace('_', ' ', $admission->status)) }}
        </span>
    </div>

    <!-- PATIENT PROFILE -->
    <div class="teal-gradient rounded-2xl p-6 text-white mb-6">
        <p class="text-sm text-teal-100">Identitas Pasien</p>

        <h2 class="text-2xl font-bold mt-2">
            {{ $admission->patient->name ?? '-' }}
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-5">
            <div>
                <p class="text-xs text-teal-100">NIK</p>
                <p class="font-semibold mt-1">
                    {{ $admission->patient->nik ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-teal-100">Nomor Rawat Inap</p>
                <p class="font-semibold mt-1">
                    {{ $admission->admission_number }}
                </p>
            </div>

            <div>
                <p class="text-xs text-teal-100">Tanggal Masuk</p>
                <p class="font-semibold mt-1">
                    {{ $admission->admitted_at?->format('d F Y H:i') ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    <!-- ROOM AND DOCTOR -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
            <h3 class="font-bold text-gray-800 mb-5">
                Informasi Perawatan
            </h3>

            <div class="space-y-4 text-sm">
                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Kamar</span>
                    <span class="font-semibold text-gray-800">
                        {{ $admission->room->room_name ?? $admission->room->room_number ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Nomor Bed</span>
                    <span class="font-semibold text-gray-800">
                        {{ $admission->bed->bed_number ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Kelas Kamar</span>
                    <span class="font-semibold text-gray-800">
                        {{ $admission->room->room_class ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">Petugas Penerimaan</span>
                    <span class="font-semibold text-gray-800">
                        {{ $admission->admittedBy->name ?? '-' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
            <h3 class="font-bold text-gray-800 mb-5">
                Dokter Penanggung Jawab
            </h3>

            <p class="text-lg font-bold text-gray-800">
                {{ $admission->attendingDoctor->name ?? '-' }}
            </p>

            <p class="text-sm text-gray-500 mt-1">
                Dokter yang bertanggung jawab atas perawatan pasien
            </p>

            <div class="border-t border-gray-100 mt-5 pt-4">
                <p class="text-xs text-gray-500">Diagnosis masuk</p>
                <p class="text-sm font-medium text-gray-800 mt-2">
                    {{ $admission->diagnosis ?: 'Belum dicatat' }}
                </p>
            </div>

            @if($admission->admission_notes)
                <div class="mt-4">
                    <p class="text-xs text-gray-500">Catatan penerimaan</p>
                    <p class="text-sm text-gray-700 mt-2">
                        {{ $admission->admission_notes }}
                    </p>
                </div>
            @endif
        </div>
    </div>

    <!-- NURSING ASSESSMENT -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm mb-6">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
            <div>
                <h3 class="font-bold text-gray-800 text-lg">
                    Asesmen Awal Keperawatan
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Pemeriksaan awal kondisi pasien selama rawat inap
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if($admission->nursingAssessment)
                    <span class="px-3 py-2 rounded-lg bg-green-50 text-green-700 text-xs font-semibold">
                        Sudah diasesmen
                    </span>
                @else
                    <span class="px-3 py-2 rounded-lg bg-orange-50 text-orange-700 text-xs font-semibold">
                        Belum diasesmen
                    </span>
                @endif

                <a href="{{ route('perawat_rawat_inap.assessments.create', $admission->id) }}"
                class="px-4 py-2 rounded-lg bg-teal-600 text-white text-xs font-semibold hover:bg-teal-700">
                    {{ $admission->nursingAssessment ? 'Edit Asesmen' : 'Isi Asesmen' }}
                </a>
            </div>
        </div>

        @if($assessment = $admission->nursingAssessment)
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                @foreach([
                    'Tekanan Darah' => $assessment->blood_pressure,
                    'Gula Darah' => $assessment->blood_sugar ? $assessment->blood_sugar.' mg/dL' : null,
                    'Berat Badan' => $assessment->weight ? $assessment->weight.' kg' : null,
                    'Tinggi Badan' => $assessment->height ? $assessment->height.' cm' : null,
                    'Suhu Tubuh' => $assessment->temperature ? $assessment->temperature.' °C' : null,
                    'Nadi' => $assessment->pulse ? $assessment->pulse.' x/menit' : null,
                    'Pernapasan' => $assessment->respiratory_rate ? $assessment->respiratory_rate.' x/menit' : null,
                    'Saturasi Oksigen' => $assessment->oxygen_saturation ? $assessment->oxygen_saturation.' %' : null,
                ] as $label => $value)
                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-xs text-gray-500">{{ $label }}</p>
                        <p class="font-bold text-gray-800 mt-2">
                            {{ $value ?: '-' }}
                        </p>
                    </div>
                @endforeach

            </div>

            <div class="mt-5 space-y-4 text-sm">
                <div>
                    <p class="text-gray-500">Keluhan pasien</p>
                    <p class="text-gray-800 mt-1">
                        {{ $assessment->complaint ?: '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Hasil asesmen keperawatan</p>
                    <p class="text-gray-800 mt-1">
                        {{ $assessment->nursing_assessment ?: '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Catatan perawat</p>
                    <p class="text-gray-800 mt-1">
                        {{ $assessment->notes ?: '-' }}
                    </p>
                </div>
            </div>

            <p class="text-xs text-gray-400 mt-5">
                Diisi oleh: {{ $assessment->nurse->name ?? '-' }}
                | {{ $assessment->created_at?->format('d/m/Y H:i') }}
            </p>
        @else
            <div class="bg-orange-50 rounded-xl p-5 text-sm text-orange-800">
                Asesmen awal keperawatan belum dilakukan untuk pasien ini.
                Form asesmen akan tersedia pada tahap berikutnya.
            </div>
        @endif
    </div>


    <!-- DOCTOR VISITS -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm mb-6">

        <div class="mb-5">
            <h3 class="font-bold text-gray-800 text-lg">
                Instruksi dan Riwayat Visite Dokter
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Informasi hasil pemeriksaan dan instruksi medis dari dokter penanggung jawab
            </p>
        </div>

        @forelse($admission->doctorVisits as $visit)

            <div class="border border-gray-100 rounded-xl p-5 mb-4">

                <div class="flex flex-wrap justify-between gap-3 mb-4">
                    <div>
                        <p class="font-bold text-gray-800">
                            {{ $visit->doctor->name ?? 'Dokter' }}
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
                            {{ $visit->visited_at?->format('d F Y, H:i') ?? '-' }}
                        </p>
                    </div>

                    <span class="px-3 py-1 h-fit rounded-full bg-teal-50 text-teal-700 text-xs font-semibold">
                        Hasil Visite
                    </span>
                </div>

                <div class="space-y-4 text-sm">

                    <div>
                        <p class="font-semibold text-gray-600 mb-1">
                            Evaluasi Medis
                        </p>
                        <p class="text-gray-800 whitespace-pre-line">
                            {{ $visit->medical_assessment ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="font-semibold text-gray-600 mb-1">
                            Diagnosis
                        </p>
                        <p class="text-gray-800 whitespace-pre-line">
                            {{ $visit->diagnosis ?: '-' }}
                        </p>
                    </div>

                    <div class="bg-blue-50 rounded-xl p-4">
                        <p class="font-bold text-blue-800 mb-2">
                            Instruksi Medis Dokter
                        </p>

                        <p class="text-blue-900 whitespace-pre-line">
                            {{ $visit->medical_instructions ?: 'Tidak ada instruksi medis yang dicatat.' }}
                        </p>
                    </div>

                    <div>
                        <p class="font-semibold text-gray-600 mb-1">
                            Rencana Terapi
                        </p>
                        <p class="text-gray-800 whitespace-pre-line">
                            {{ $visit->treatment_plan ?: '-' }}
                        </p>
                    </div>

                    @if($visit->notes)
                        <div>
                            <p class="font-semibold text-gray-600 mb-1">
                                Catatan Dokter
                            </p>
                            <p class="text-gray-800 whitespace-pre-line">
                                {{ $visit->notes }}
                            </p>
                        </div>
                    @endif

                </div>
            </div>

        @empty

            <div class="bg-orange-50 rounded-xl p-5 text-sm text-orange-800">
                Belum terdapat catatan visite dari dokter untuk pasien ini.
            </div>

        @endforelse

    </div>


    <!-- NURSING NOTES -->
    <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
        <div>
            <h3 class="font-bold text-gray-800 text-lg">
                Catatan Perkembangan Keperawatan
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Riwayat dokumentasi perkembangan kondisi pasien
            </p>
        </div>

        @if($admission->status === 'dirawat')
            <a href="{{ route('perawat_rawat_inap.notes.create', $admission->id) }}"
            class="px-4 py-2 rounded-lg bg-teal-600 text-white text-xs font-semibold hover:bg-teal-700">
                + Tambah Catatan SOAP
            </a>
        @endif
    </div>

    <div class="text-center text-xs text-gray-400 py-5">
        SIMRS - Sistem Informasi Manajemen Rumah Sakit
    </div>

</div>
</body>
</html>
