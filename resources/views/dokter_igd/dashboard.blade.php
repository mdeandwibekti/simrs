<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dokter IGD - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-white border-b border-slate-200 px-6 py-4">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <div>
                <h1 class="text-xl font-bold text-teal-700">SIMRS</h1>
                <p class="text-sm text-slate-500">Instalasi Gawat Darurat</p>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-sm text-slate-500">Dokter IGD</p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 px-4 py-2 rounded-xl text-sm font-semibold">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-8">

        <!-- JUDUL -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-slate-800">
                Dashboard Dokter IGD
            </h2>
            <p class="text-slate-500 mt-1">
                Daftar pasien Instalasi Gawat Darurat yang membutuhkan penanganan dokter.
            </p>
        </div>

        <!-- RINGKASAN -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <p class="text-sm text-slate-500">Menunggu Pemeriksaan</p>
                <p class="text-3xl font-bold text-amber-600 mt-2">
                    {{ $totalWaiting }}
                </p>
                <p class="text-xs text-slate-400 mt-2">
                    Pasien sudah menjalani triase
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <p class="text-sm text-slate-500">Sedang Ditangani</p>
                <p class="text-3xl font-bold text-blue-600 mt-2">
                    {{ $beingHandled }}
                </p>
                <p class="text-xs text-slate-400 mt-2">
                    Pasien dalam proses pelayanan dokter
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <p class="text-sm text-slate-500">Selesai Hari Ini</p>
                <p class="text-3xl font-bold text-emerald-600 mt-2">
                    {{ $completedToday }}
                </p>
                <p class="text-xs text-slate-400 mt-2">
                    Kunjungan IGD yang selesai hari ini
                </p>
            </div>

        </div>

        <!-- DAFTAR PASIEN -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">

            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-800">
                    Daftar Pasien IGD
                </h3>
                <p class="text-sm text-slate-500 mt-1">
                    Pasien diurutkan berdasarkan kategori triase dan waktu kedatangan.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-6 py-4 font-semibold">No.</th>
                            <th class="px-6 py-4 font-semibold">Nomor Kunjungan</th>
                            <th class="px-6 py-4 font-semibold">Pasien</th>
                            <th class="px-6 py-4 font-semibold">Keluhan Utama</th>
                            <th class="px-6 py-4 font-semibold">Triase</th>
                            <th class="px-6 py-4 font-semibold">Kedatangan</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($visits as $index => $visit)
                            <tr class="hover:bg-slate-50">

                                <td class="px-6 py-4 text-slate-500">
                                    {{ $visits->firstItem() + $index }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-800">
                                        {{ $visit->visit_number }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $visit->patient->name ?? 'Pasien tidak ditemukan' }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $visit->patient->nik ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-slate-600 max-w-xs">
                                    {{ \Illuminate\Support\Str::limit($visit->chief_complaint ?? '-', 65) }}
                                </td>

                                <td class="px-6 py-4">
                                    @php
                                        $triageColors = [
                                            'merah' => 'bg-red-100 text-red-700',
                                            'kuning' => 'bg-amber-100 text-amber-700',
                                            'hijau' => 'bg-emerald-100 text-emerald-700',
                                            'hitam' => 'bg-slate-200 text-slate-700',
                                        ];

                                        $triage = $visit->triage_level;
                                    @endphp

                                    @if ($triage)
                                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $triageColors[$triage] ?? 'bg-slate-100 text-slate-600' }}">
                                            {{ ucfirst($triage) }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">Belum ada</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $visit->arrival_at?->format('d-m-Y H:i') ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($visit->status === 'menunggu_dokter')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                            Menunggu Dokter
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                            Sedang Ditangani
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <a href="{{ route('dokter_igd.visits.show', $visit->id) }}"
                                    class="inline-block bg-teal-50 hover:bg-teal-100 text-teal-700 px-4 py-2 rounded-lg font-semibold text-xs">
                                        Lihat Detail
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <div class="text-slate-400 mb-2">
                                        <span class="text-3xl">📋</span>
                                    </div>
                                    <p class="font-semibold text-slate-600">
                                        Belum ada pasien yang menunggu pemeriksaan
                                    </p>
                                    <p class="text-sm text-slate-400 mt-1">
                                        Pasien akan muncul setelah petugas Perawat IGD menyelesaikan triase.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            @if ($visits->hasPages())
                <div class="p-6 border-t border-slate-100">
                    {{ $visits->links() }}
                </div>
            @endif

        </div>

        <p class="text-xs text-slate-400 mt-6">
            SIMRS | Modul Pelayanan Instalasi Gawat Darurat
        </p>

    </main>

</body>
</html>
