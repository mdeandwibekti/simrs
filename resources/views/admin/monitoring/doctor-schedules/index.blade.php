<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Jadwal Dokter | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">

<div class="max-w-7xl mx-auto px-5 py-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <a href="{{ route('admin.monitoring.dashboard') }}"
               class="text-sm text-teal-700 font-semibold hover:underline">
                ← Kembali ke Monitoring
            </a>
            <h1 class="text-2xl font-bold text-slate-800 mt-3">
                Manajemen Jadwal Dokter
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Atur tanggal dan jam praktik setiap dokter.
            </p>
        </div>

        <a href="{{ route('admin.monitoring.doctor-schedules.create') }}"
           class="bg-teal-700 hover:bg-teal-800 text-white px-5 py-3 rounded-xl font-semibold text-sm text-center">
            + Tambah Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="font-bold text-slate-800">Daftar Jadwal Praktik</h2>
            <p class="text-xs text-slate-500 mt-1">
                Jadwal ditampilkan berdasarkan tanggal dan jam mulai.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Dokter</th>
                        <th class="px-5 py-4">Spesialisasi</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Jam Praktik</th>
                        <th class="px-5 py-4">Keterangan</th>
                        <th class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($schedules as $schedule)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4">
                                {{ $schedules->firstItem() + $loop->index }}
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $schedule->doctor->name ?? 'Dokter tidak tersedia' }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $schedule->doctor->specialization ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $schedule->schedule_date->translatedFormat('d F Y') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ substr($schedule->start_time, 0, 5) }}
                                -
                                {{ substr($schedule->end_time, 0, 5) }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $schedule->notes ?: '-' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.monitoring.doctor-schedules.edit', $schedule) }}"
                                   class="text-blue-600 font-semibold hover:underline mr-3">
                                    Edit
                                </a>

                                <form action="{{ route('admin.monitoring.doctor-schedules.destroy', $schedule) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 font-semibold hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-500">
                                Belum ada jadwal dokter yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $schedules->links() }}
        </div>
    </div>

</div>
</body>
</html>
