<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrasi Rawat Inap - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">

<div class="max-w-7xl mx-auto px-5 py-9">

    <div class="mb-8">
        <p class="text-xs font-bold tracking-widest text-teal-700 mb-2">
            SIMRS | UNIT RAWAT INAP
        </p>

        <h1 class="text-3xl font-bold">
            Dashboard Administrasi Rawat Inap
        </h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 px-4 py-2 rounded-xl text-sm font-semibold">
                 Logout
            </button>
        </form>

        <p class="text-sm text-slate-500 mt-2">
            Selamat datang, {{ auth()->user()->name }}.
            Kelola proses administrasi penerimaan pasien rawat inap.
        </p>
        
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="text-sm text-slate-500 mb-3">
                Kamar Aktif
            </div>

            <div class="text-3xl font-bold text-teal-700">
                {{ $totalRooms }}
            </div>

            <p class="text-xs text-slate-400 mt-2">
                Total kamar yang dapat digunakan
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="text-sm text-slate-500 mb-3">
                Tempat Tidur Tersedia
            </div>

            <div class="text-3xl font-bold text-emerald-600">
                {{ $availableBeds }}
            </div>

            <p class="text-xs text-slate-400 mt-2">
                Tempat tidur yang siap digunakan
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="text-sm text-slate-500 mb-3">
                Rekomendasi Rawat Inap dari IGD
            </div>

            <div class="text-3xl font-bold text-amber-600">
                {{ $igdReferrals }}
            </div>

            <p class="text-xs text-slate-400 mt-2">
                Kunjungan IGD dengan rekomendasi rawat inap
            </p>
        </div>

    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-slate-100">
            <h2 class="font-bold text-lg">
                Rekomendasi Rawat Inap dari IGD
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Daftar pasien IGD yang telah direkomendasikan dokter untuk rawat inap.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nomor Kunjungan</th>
                        <th class="px-6 py-4">Nama Pasien</th>
                        <th class="px-6 py-4">Dokter</th>
                        <th class="px-6 py-4">Diagnosis</th>
                        <th class="px-6 py-4">Tanggal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($latestReferrals as $index => $visit)
                        <tr class="hover:bg-teal-50/40">

                            <td class="px-6 py-4">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4 font-semibold">
                                {{ $visit->visit_number }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $visit->patient->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $visit->assignedDoctor->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $visit->diagnosis ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $visit->updated_at?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="px-6 py-12 text-center text-slate-400">
                                Belum ada rekomendasi rawat inap dari IGD.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

    <div class="mt-6 text-xs text-slate-400">
        Sistem Informasi Manajemen Rumah Sakit
    </div>

</div>

</body>
</html>
