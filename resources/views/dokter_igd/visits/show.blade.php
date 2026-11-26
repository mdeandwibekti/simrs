<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pasien IGD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">

<nav class="bg-white border-b px-6 py-4">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-teal-700">SIMRS</h1>
            <p class="text-sm text-slate-500">Detail Kunjungan IGD</p>
        </div>

        <div class="flex items-center gap-4">
            <span class="text-sm font-semibold">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="px-4 py-2 rounded-xl bg-red-50 text-red-600 text-sm">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<main class="max-w-6xl mx-auto px-6 py-8">

    <a href="{{ route('dokter_igd.dashboard') }}"
       class="text-teal-700 text-sm font-semibold">
        ← Kembali ke Dashboard
    </a>

    @if(session('success'))
        <div class="mt-5 p-4 rounded-xl bg-emerald-50 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-5 bg-white border rounded-2xl p-6">
        <div class="flex flex-wrap justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    {{ $visit->patient->name }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Nomor kunjungan: {{ $visit->visit_number }}
                </p>
            </div>

            <span class="h-fit px-3 py-2 rounded-full text-sm font-semibold bg-teal-50 text-teal-700">
                {{ ucfirst(str_replace('_', ' ', $visit->status)) }}
            </span>
        </div>

        <div class="grid md:grid-cols-2 gap-5 mt-6">
            <div>
                <p class="text-sm text-slate-500">NIK</p>
                <p class="font-semibold">{{ $visit->patient->nik }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Tanggal Lahir</p>
                <p class="font-semibold">
                    {{ $visit->patient->birth_date?->format('d-m-Y') ?? '-' }}
                </p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Jenis Kelamin</p>
                <p class="font-semibold">{{ $visit->patient->gender }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Nomor Telepon</p>
                <p class="font-semibold">{{ $visit->patient->phone ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Waktu Kedatangan</p>
                <p class="font-semibold">
                    {{ $visit->arrival_at?->format('d-m-Y H:i') ?? '-' }}
                </p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Kategori Triase</p>
                <p class="font-semibold">
                    {{ ucfirst($visit->triage_level ?? '-') }}
                </p>
            </div>
        </div>
    </div>

    <div class="mt-6 bg-white border rounded-2xl p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-4">
            Keluhan dan Hasil Triase
        </h3>

        <p class="text-sm text-slate-500">Keluhan utama</p>
        <p class="mb-5">{{ $visit->chief_complaint }}</p>

        @if($visit->latestAssessment)
            @php($assessment = $visit->latestAssessment)

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div>
                    <p class="text-sm text-slate-500">Tekanan Darah</p>
                    <p class="font-semibold">{{ $assessment->blood_pressure ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Nadi</p>
                    <p class="font-semibold">{{ $assessment->pulse ?? '-' }} kali/menit</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Frekuensi Napas</p>
                    <p class="font-semibold">{{ $assessment->respiratory_rate ?? '-' }} kali/menit</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Suhu</p>
                    <p class="font-semibold">{{ $assessment->temperature ?? '-' }} °C</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Saturasi Oksigen</p>
                    <p class="font-semibold">{{ $assessment->oxygen_saturation ?? '-' }}%</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Skala Nyeri</p>
                    <p class="font-semibold">{{ $assessment->pain_scale ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Airway</p>
                    <p class="font-semibold">{{ $assessment->airway ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Breathing</p>
                    <p class="font-semibold">{{ $assessment->breathing ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Circulation</p>
                    <p class="font-semibold">{{ $assessment->circulation ?? '-' }}</p>
                </div>
            </div>

            <div class="mt-5">
                <p class="text-sm text-slate-500">Kesadaran</p>
                <p class="font-semibold">{{ $assessment->consciousness ?? '-' }}</p>
            </div>

            <div class="mt-5">
                <p class="text-sm text-slate-500">Catatan triase</p>
                <p>{{ $assessment->notes ?? '-' }}</p>
            </div>
        @else
            <p class="text-slate-400">Belum terdapat hasil triase.</p>
        @endif
    </div>

    @if($visit->diagnosis)
        <div class="mt-6 bg-white border rounded-2xl p-6">
            <h3 class="text-lg font-bold mb-4">Hasil Pemeriksaan Dokter</h3>
            <p class="text-sm text-slate-500">Pemeriksaan</p>
            <p class="mb-4">{{ $visit->doctor_assessment }}</p>

            <p class="text-sm text-slate-500">Diagnosis</p>
            <p class="font-semibold mb-4">{{ $visit->diagnosis }}</p>

            <p class="text-sm text-slate-500">Catatan dokter</p>
            <p>{{ $visit->doctor_notes ?? '-' }}</p>

            <p class="text-xs text-slate-400 mt-4">
                Pemeriksa: {{ $visit->examinedBy->name ?? '-' }}
                |
                {{ $visit->examined_at?->format('d-m-Y H:i') ?? '-' }}
            </p>
        </div>
    @endif

    <div class="mt-6 bg-white border rounded-2xl p-6">
        <h3 class="text-lg font-bold mb-4">Riwayat Tindakan Medis</h3>

        @forelse($visit->treatments as $treatment)
            <div class="py-3 border-b last:border-0">
                <p class="font-semibold">{{ $treatment->treatment_name }}</p>
                <p class="text-sm text-slate-500">
                    {{ $treatment->treatment_type }}
                    | Jumlah: {{ $treatment->quantity }}
                    | Status: {{ $treatment->status }}
                </p>
                @if($treatment->description)
                    <p class="text-sm mt-1">{{ $treatment->description }}</p>
                @endif
            </div>
        @empty
            <p class="text-slate-400">Belum ada tindakan medis.</p>
        @endforelse
    </div>

    @if(in_array($visit->status, ['menunggu_dokter', 'ditangani']))
        <div class="mt-6">
            <a href="{{ route('dokter_igd.visits.examination', $visit->id) }}"
               class="inline-block bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-xl font-semibold">
                {{ $visit->status === 'ditangani' ? 'Lanjutkan Pemeriksaan' : 'Mulai Pemeriksaan' }}
            </a>
        </div>
    @else
        <div class="mt-6 p-4 bg-slate-100 rounded-xl text-slate-600">
            Kunjungan ini sudah ditutup. Tindak lanjut:
            <strong>{{ $visit->disposition ?? '-' }}</strong>
        </div>
    @endif

</main>
</body>
</html>
