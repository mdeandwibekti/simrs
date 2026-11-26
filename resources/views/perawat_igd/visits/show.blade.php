<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kunjungan IGD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

<main class="max-w-5xl mx-auto p-6">

    <a href="{{ route('perawat_igd.dashboard') }}"
       class="text-teal-700 font-semibold text-sm">
        ← Kembali ke Dashboard
    </a>

    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mt-5 mb-6">
        <div>
            <h1 class="text-2xl font-bold">Detail Kunjungan IGD</h1>
            <p class="text-slate-500">{{ $visit->visit_number }}</p>
        </div>

        @if($visit->status === 'menunggu_triase')
            <a href="{{ route('perawat_igd.visits.triage', $visit) }}"
               class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-3 rounded-xl font-semibold text-center">
                Lakukan Triase
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
            {{ session('error') }}
        </div>
    @endif

    <section class="bg-white border border-slate-200 rounded-2xl p-6 mb-5">
        <h2 class="font-bold text-lg mb-5">Identitas Pasien</h2>

        <div class="grid sm:grid-cols-2 gap-5 text-sm">
            <div>
                <p class="text-slate-500">Nama Pasien</p>
                <p class="font-semibold mt-1">{{ $visit->patient->name }}</p>
            </div>
            <div>
                <p class="text-slate-500">NIK</p>
                <p class="font-semibold mt-1">{{ $visit->patient->nik }}</p>
            </div>
            <div>
                <p class="text-slate-500">Tanggal Lahir</p>
                <p class="font-semibold mt-1">{{ $visit->patient->birth_date?->format('d-m-Y') ?? '-' }}</p>
            </div>
            <div>
                <p class="text-slate-500">Jenis Kelamin</p>
                <p class="font-semibold mt-1">{{ $visit->patient->gender }}</p>
            </div>
            <div>
                <p class="text-slate-500">Nomor Telepon</p>
                <p class="font-semibold mt-1">{{ $visit->patient->phone ?: '-' }}</p>
            </div>
            <div>
                <p class="text-slate-500">Golongan Darah</p>
                <p class="font-semibold mt-1">{{ $visit->patient->blood_type ?: '-' }}</p>
            </div>
            <div class="sm:col-span-2">
                <p class="text-slate-500">Alergi</p>
                <p class="font-semibold mt-1">{{ $visit->patient->allergies ?: 'Belum ada informasi' }}</p>
            </div>
            <div class="sm:col-span-2">
                <p class="text-slate-500">Alamat</p>
                <p class="font-semibold mt-1">{{ $visit->patient->address ?: '-' }}</p>
            </div>
        </div>
    </section>

    <section class="bg-white border border-slate-200 rounded-2xl p-6 mb-5">
        <h2 class="font-bold text-lg mb-5">Informasi Kunjungan</h2>

        <div class="grid sm:grid-cols-2 gap-5 text-sm">
            <div>
                <p class="text-slate-500">Nomor Kunjungan</p>
                <p class="font-semibold mt-1">{{ $visit->visit_number }}</p>
            </div>
            <div>
                <p class="text-slate-500">Waktu Kedatangan</p>
                <p class="font-semibold mt-1">{{ $visit->arrival_at->format('d-m-Y H:i') }}</p>
            </div>
            <div>
                <p class="text-slate-500">Petugas Pendaftaran</p>
                <p class="font-semibold mt-1">{{ $visit->registeredBy?->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-slate-500">Dokter Penanggung Jawab</p>
                <p class="font-semibold mt-1">{{ $visit->assignedDoctor?->name ?? 'Belum ditentukan' }}</p>
            </div>
            <div>
                <p class="text-slate-500">Status</p>
                <p class="font-semibold mt-1">{{ str_replace('_', ' ', ucfirst($visit->status)) }}</p>
            </div>
            <div>
                <p class="text-slate-500">Kategori Triase</p>
                <p class="font-semibold mt-1 capitalize">{{ $visit->triage_level ?: 'Belum dilakukan' }}</p>
            </div>
            <div class="sm:col-span-2">
                <p class="text-slate-500">Keluhan Utama</p>
                <p class="font-semibold mt-1">{{ $visit->chief_complaint }}</p>
            </div>
            <div class="sm:col-span-2">
                <p class="text-slate-500">Catatan Pendaftaran</p>
                <p class="font-semibold mt-1">{{ $visit->notes ?: '-' }}</p>
            </div>
        </div>
    </section>

    <section class="bg-white border border-slate-200 rounded-2xl p-6 mb-5">
        <h2 class="font-bold text-lg mb-5">Riwayat Pemeriksaan Triase</h2>

        @forelse($visit->assessments->sortByDesc('assessed_at') as $assessment)
            <div class="border border-slate-200 rounded-xl p-5 mb-4">
                <div class="flex flex-wrap justify-between gap-2 mb-4">
                    <p class="font-bold capitalize">Triase {{ $assessment->triage_level }}</p>
                    <p class="text-xs text-slate-500">
                        {{ $assessment->assessed_at?->format('d-m-Y H:i') }}
                    </p>
                </div>

                <div class="grid sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-slate-500">Tekanan Darah</p>
                        <p class="font-semibold">{{ $assessment->blood_pressure ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Nadi</p>
                        <p class="font-semibold">{{ $assessment->pulse ? $assessment->pulse . ' x/menit' : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Pernapasan</p>
                        <p class="font-semibold">{{ $assessment->respiratory_rate ? $assessment->respiratory_rate . ' x/menit' : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Suhu</p>
                        <p class="font-semibold">{{ $assessment->temperature !== null ? $assessment->temperature . ' °C' : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Saturasi Oksigen</p>
                        <p class="font-semibold">{{ $assessment->oxygen_saturation !== null ? $assessment->oxygen_saturation . ' %' : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Skala Nyeri</p>
                        <p class="font-semibold">{{ $assessment->pain_scale ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Airway</p>
                        <p class="font-semibold">{{ $assessment->airway ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Breathing</p>
                        <p class="font-semibold">{{ $assessment->breathing ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Circulation</p>
                        <p class="font-semibold">{{ $assessment->circulation ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Kesadaran</p>
                        <p class="font-semibold">{{ $assessment->consciousness ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Petugas Pemeriksa</p>
                        <p class="font-semibold">{{ $assessment->assessedBy?->name ?? '-' }}</p>
                    </div>
                    <div class="sm:col-span-3">
                        <p class="text-slate-500">Catatan</p>
                        <p class="font-semibold">{{ $assessment->notes ?: '-' }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-slate-500 text-sm">Belum ada pemeriksaan triase.</p>
        @endforelse
    </section>

    <section class="bg-white border border-slate-200 rounded-2xl p-6">
        <h2 class="font-bold text-lg mb-4">Riwayat Tindakan</h2>

        @forelse($visit->treatments as $treatment)
            <div class="border-b border-slate-100 py-3 text-sm">
                <p class="font-semibold">{{ $treatment->treatment_name }}</p>
                <p class="text-slate-500">
                    {{ $treatment->treatment_type }} |
                    {{ $treatment->status }}
                </p>
            </div>
        @empty
            <p class="text-slate-500 text-sm">Belum ada tindakan yang dicatat.</p>
        @endforelse
    </section>

</main>
</body>
</html>
