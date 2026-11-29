<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pasien Rawat Inap | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

<div class="min-h-screen">

    <!-- Header -->
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-5 py-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold tracking-widest text-teal-700">
                    SIMRS | UNIT RAWAT INAP
                </p>
                <h1 class="text-2xl font-bold mt-1">Detail Pasien Rawat Inap</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Informasi perawatan dan perkembangan kondisi pasien.
                </p>
            </div>

            <a href="{{ route('dokter_rawat_inap.dashboard') }}"
               class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50">
                Kembali ke Dashboard
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-5 py-7">

        <!-- Flash Message -->
        @if(session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Identitas dan Ringkasan Rawat Inap -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                <div>
                    <p class="text-xs font-bold tracking-wider text-teal-700 mb-2">
                        NOMOR RAWAT INAP
                    </p>
                    <h2 class="text-xl font-bold">
                        {{ $admission->admission_number }}
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Terdaftar sejak
                        {{ $admission->admitted_at?->format('d-m-Y H:i') ?? '-' }}
                    </p>
                </div>

                <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold
                    {{ $admission->status === 'dirawat'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-slate-100 text-slate-600' }}">
                    {{ ucfirst(str_replace('_', ' ', $admission->status)) }}
                </span>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h3 class="font-bold text-lg mb-4">Identitas Pasien</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 text-sm">
                    <div>
                        <p class="text-slate-500 mb-1">Nama Pasien</p>
                        <p class="font-semibold text-slate-800">
                            {{ $admission->patient->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500 mb-1">NIK</p>
                        <p class="font-semibold">
                            {{ $admission->patient->nik ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500 mb-1">Jenis Kelamin</p>
                        <p class="font-semibold">
                            {{ $admission->patient->gender ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500 mb-1">Tanggal Lahir</p>
                        <p class="font-semibold">
                            {{ $admission->patient->birth_date?->format('d-m-Y') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500 mb-1">Dokter Penanggung Jawab</p>
                        <p class="font-semibold">
                            {{ $admission->attendingDoctor->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500 mb-1">Petugas Penerimaan</p>
                        <p class="font-semibold">
                            {{ $admission->admittedBy->name ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-100 mt-6 pt-6">
                <h3 class="font-bold text-lg mb-4">Informasi Perawatan</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 text-sm">
                    <div>
                        <p class="text-slate-500 mb-1">Nomor Kamar</p>
                        <p class="font-semibold">
                            {{ $admission->room->room_number ?? '-' }}
                            {{ $admission->room->room_name ? ' - ' . $admission->room->room_name : '' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500 mb-1">Kelas Kamar</p>
                        <p class="font-semibold">
                            {{ $admission->room->room_class ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500 mb-1">Tempat Tidur</p>
                        <p class="font-semibold">
                            {{ $admission->bed->bed_number ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500 mb-1">Tarif Kamar per Hari</p>
                        <p class="font-semibold">
                            @if($admission->room)
                                Rp {{ number_format((float) $admission->room->daily_rate, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500 mb-1">Sumber Penerimaan</p>
                        <p class="font-semibold">
                            @if($admission->source_type === 'igd')
                                Instalasi Gawat Darurat
                            @elseif($admission->source_type === 'rawat_jalan')
                                Rawat Jalan
                            @else
                                {{ ucfirst(str_replace('_', ' ', $admission->source_type)) }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mt-5">
                    <p class="text-slate-500 text-sm mb-1">Diagnosis Penerimaan</p>
                    <p class="font-semibold">
                        {{ $admission->diagnosis ?: 'Belum diisi' }}
                    </p>
                </div>

                @if($admission->admission_notes)
                    <div class="mt-4">
                        <p class="text-slate-500 text-sm mb-1">Catatan Penerimaan</p>
                        <p class="text-sm">{{ $admission->admission_notes }}</p>
                    </div>
                @endif
            </div>
        </section>

        <!-- Pengkajian Keperawatan -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-lg font-bold">Pengkajian Awal Keperawatan</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Data pemeriksaan awal yang dicatat oleh perawat.
                    </p>
                </div>

                @if($admission->nursingAssessment)
                    <span class="rounded-full bg-green-100 text-green-700 px-3 py-1 text-xs font-bold">
                        Sudah Dikaji
                    </span>
                @else
                    <span class="rounded-full bg-amber-100 text-amber-700 px-3 py-1 text-xs font-bold">
                        Belum Dikaji
                    </span>
                @endif
            </div>

            @if($admission->nursingAssessment)
                @php
                    $assessment = $admission->nursingAssessment;
                @endphp

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach([
                        'Tekanan Darah' => $assessment->blood_pressure,
                        'Gula Darah' => $assessment->blood_sugar ? $assessment->blood_sugar . ' mg/dL' : null,
                        'Berat Badan' => $assessment->weight ? $assessment->weight . ' kg' : null,
                        'Tinggi Badan' => $assessment->height ? $assessment->height . ' cm' : null,
                        'Suhu Tubuh' => $assessment->temperature ? $assessment->temperature . ' °C' : null,
                        'Denyut Nadi' => $assessment->pulse ? $assessment->pulse . ' kali/menit' : null,
                        'Frekuensi Napas' => $assessment->respiratory_rate ? $assessment->respiratory_rate . ' kali/menit' : null,
                        'Saturasi Oksigen' => $assessment->oxygen_saturation ? $assessment->oxygen_saturation . ' %' : null,
                    ] as $label => $value)
                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                            <p class="text-xs text-slate-500 mb-2">{{ $label }}</p>
                            <p class="font-bold text-slate-800">
                                {{ $value ?: '-' }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5 text-sm">
                    <div>
                        <p class="text-slate-500 mb-1">Keluhan Pasien</p>
                        <p class="whitespace-pre-line">{{ $assessment->complaint ?: '-' }}</p>
                    </div>

                    <div>
                        <p class="text-slate-500 mb-1">Hasil Pengkajian Perawat</p>
                        <p class="whitespace-pre-line">{{ $assessment->nursing_assessment ?: '-' }}</p>
                    </div>
                </div>

                @if($assessment->notes)
                    <div class="mt-4 text-sm">
                        <p class="text-slate-500 mb-1">Catatan Perawat</p>
                        <p class="whitespace-pre-line">{{ $assessment->notes }}</p>
                    </div>
                @endif

                <p class="text-xs text-slate-400 mt-5">
                    Dikaji oleh: {{ $assessment->nurse->name ?? '-' }}
                </p>
            @else
                <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-6 text-center">
                    <p class="text-sm text-slate-500">
                        Belum terdapat pengkajian awal keperawatan untuk pasien ini.
                    </p>
                </div>
            @endif
        </section>

        <!-- Catatan Perkembangan Keperawatan -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
            <div class="mb-5">
                <h2 class="text-lg font-bold">Catatan Perkembangan Keperawatan</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Riwayat perkembangan kondisi pasien berdasarkan dokumentasi perawat.
                </p>
            </div>

            @forelse($admission->nursingNotes as $note)
                <div class="border border-slate-200 rounded-xl p-5 mb-4 last:mb-0">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <p class="font-semibold text-teal-800">
                            {{ $note->recorded_at?->format('d-m-Y H:i') ?? '-' }}
                        </p>
                        <p class="text-xs text-slate-500">
                            Perawat: {{ $note->nurse->name ?? '-' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Subjektif (S)</p>
                            <p class="whitespace-pre-line">{{ $note->subjective ?: '-' }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Objektif (O)</p>
                            <p class="whitespace-pre-line">{{ $note->objective ?: '-' }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Asesmen (A)</p>
                            <p class="whitespace-pre-line">{{ $note->assessment ?: '-' }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Rencana (P)</p>
                            <p class="whitespace-pre-line">{{ $note->plan ?: '-' }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Intervensi</p>
                            <p class="whitespace-pre-line">{{ $note->intervention ?: '-' }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Catatan Tambahan</p>
                            <p class="whitespace-pre-line">{{ $note->notes ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-6 text-center">
                    <p class="text-sm text-slate-500">
                        Belum ada catatan perkembangan keperawatan.
                    </p>
                </div>
            @endforelse
        </section>

        <!-- Riwayat Visite Dokter -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-lg font-bold">Riwayat Visite Dokter</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Dokumentasi pemeriksaan dan instruksi medis selama rawat inap.
                    </p>
                </div>
                
                @if($admission->status === 'dirawat')
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('dokter_rawat_inap.visits.create', $admission->id) }}"
                        class="rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">
                            + Tambah Visite
                        </a>

                        <a href="{{ route('dokter_rawat_inap.discharges.create', $admission->id) }}"
                        class="rounded-xl bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-amber-700">
                            Ajukan Pasien Pulang
                        </a>
                    </div>
                @elseif($admission->status === 'menunggu_pulang')
                    <span class="rounded-xl bg-amber-100 px-4 py-2.5 text-sm font-semibold text-amber-800">
                        Menunggu Konfirmasi Administrasi
                    </span>
                @endif

            </div>

            @forelse($admission->doctorVisits as $visit)
                <div class="border border-slate-200 rounded-xl p-5 mb-4 last:mb-0">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <p class="font-bold text-teal-800">
                            {{ $visit->visited_at?->format('d-m-Y H:i') ?? '-' }}
                        </p>
                        <p class="text-xs text-slate-500">
                            Dokter: {{ $visit->doctor->name ?? '-' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Subjektif</p>
                            <p class="whitespace-pre-line">{{ $visit->subjective ?: '-' }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Objektif</p>
                            <p class="whitespace-pre-line">{{ $visit->objective ?: '-' }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Evaluasi Medis</p>
                            <p class="whitespace-pre-line">{{ $visit->medical_assessment ?: '-' }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Diagnosis</p>
                            <p class="whitespace-pre-line">{{ $visit->diagnosis ?: '-' }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Instruksi Medis</p>
                            <p class="whitespace-pre-line">{{ $visit->medical_instructions ?: '-' }}</p>
                        </div>

                        <div>
                            <p class="font-semibold text-slate-600 mb-1">Rencana Terapi</p>
                            <p class="whitespace-pre-line">{{ $visit->treatment_plan ?: '-' }}</p>
                        </div>
                    </div>

                    @if($visit->notes)
                        <div class="mt-4 text-sm">
                            <p class="font-semibold text-slate-600 mb-1">Catatan Tambahan</p>
                            <p class="whitespace-pre-line">{{ $visit->notes }}</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-6 text-center">
                    <p class="text-sm text-slate-500">
                        Belum ada riwayat visite dokter untuk pasien ini.
                    </p>
                    @if($admission->status === 'dirawat')
                        <p class="text-xs text-slate-400 mt-2">
                            Silakan lakukan visite pertama dan dokumentasikan hasil pemeriksaan.
                        </p>
                    @endif
                </div>
            @endforelse
        </section>

        <!-- Ringkasan Pulang -->
        @if($admission->discharged_at || $admission->discharge_summary)
            <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
                <h2 class="text-lg font-bold mb-4">Informasi Kepulangan</h2>

                <div class="text-sm">
                    <p class="text-slate-500 mb-1">Tanggal Keluar</p>
                    <p class="font-semibold">
                        {{ $admission->discharged_at?->format('d-m-Y H:i') ?? '-' }}
                    </p>
                </div>

                <div class="mt-4 text-sm">
                    <p class="text-slate-500 mb-1">Ringkasan Pulang</p>
                    <p class="whitespace-pre-line">
                        {{ $admission->discharge_summary ?: '-' }}
                    </p>
                </div>
            </section>
        @endif

        <div class="flex justify-end pb-8">
            <a href="{{ route('dokter_rawat_inap.dashboard') }}"
               class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold hover:bg-slate-100">
                Kembali ke Dashboard
            </a>
        </div>

    </main>
</div>

</body>
</html>
