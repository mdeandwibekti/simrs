<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perawat IGD - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

<nav class="bg-white border-b border-slate-200 px-6 py-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-teal-700">SIMRS | IGD</h1>
            <p class="text-xs text-slate-500">Instalasi Gawat Darurat</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="text-sm text-right">
                <p class="font-semibold">{{ auth()->user()->name }}</p>
                <p class="text-slate-500">Perawat IGD</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="bg-red-50 hover:bg-red-100 text-red-600
                            border border-red-200 px-4 py-2 rounded-xl
                            text-sm font-semibold transition">
                    Logout
                </button>
            </form>
        </div>

    </div>
</nav>

<main class="max-w-7xl mx-auto p-6">

    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold">Dashboard Perawat IGD</h2>
            <p class="text-slate-500 mt-1">
                Monitoring pendaftaran, triase, dan antrean pasien IGD.
            </p>
        </div>

        <a href="{{ route('perawat_igd.visits.create') }}"
           class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-3 rounded-xl font-semibold text-center">
            + Pendaftaran Pasien IGD
        </a>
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

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">

        @php
            $stats = [
                ['Total Pasien Hari Ini', $totalToday, 'blue'],
                ['Menunggu Triase', $waitingTriage, 'amber'],
                ['Menunggu Dokter', $waitingDoctor, 'orange'],
                ['Sedang Ditangani', $beingHandled, 'teal'],
                ['Selesai Hari Ini', $completed, 'green'],
            ];
        @endphp

        @foreach($stats as $stat)
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
                <p class="text-sm text-slate-500">{{ $stat[0] }}</p>
                <p class="text-3xl font-bold mt-3">{{ $stat[1] }}</p>
            </div>
        @endforeach

    </div>

    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-lg">Antrean Pasien IGD</h3>
                <p class="text-sm text-slate-500">Kunjungan pasien hari ini</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="p-4 text-left">Nomor Kunjungan</th>
                        <th class="p-4 text-left">Pasien</th>
                        <th class="p-4 text-left">Waktu Datang</th>
                        <th class="p-4 text-left">Triase</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">

                @forelse($visits as $visit)
                    <tr class="hover:bg-slate-50">
                        <td class="p-4 font-semibold text-teal-700">
                            {{ $visit->visit_number }}
                        </td>
                        <td class="p-4">
                            <p class="font-semibold">{{ $visit->patient->name }}</p>
                            <p class="text-xs text-slate-500">{{ $visit->patient->nik }}</p>
                        </td>
                        <td class="p-4">
                            {{ $visit->arrival_at->format('H:i') }}
                        </td>
                        <td class="p-4">
                            @if($visit->triage_level)
                                <span class="capitalize font-semibold">
                                    {{ $visit->triage_level }}
                                </span>
                            @else
                                <span class="text-slate-400">Belum triase</span>
                            @endif
                        </td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-xs bg-slate-100 text-slate-700">
                                {{ str_replace('_', ' ', ucfirst($visit->status)) }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <a href="{{ route('perawat_igd.visits.show', $visit) }}"
                               class="text-teal-700 font-semibold hover:underline">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-500">
                            Belum ada pasien IGD hari ini.
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $visits->links() }}
        </div>

    </section>

</main>
</body>
</html>
