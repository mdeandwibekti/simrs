<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kamar Rawat Inap - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800">

<nav class="bg-white border-b px-6 py-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center gap-4">
        <div>
            <h1 class="font-bold text-xl">SIMRS</h1>
            <p class="text-xs text-slate-500">Manajemen Kamar Rawat Inap</p>
        </div>
        <a href="{{ route('admin.back-office') }}"
           class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-sm font-semibold">
            Kembali ke Back Office
        </a>
    </div>
</nav>

<main class="max-w-7xl mx-auto px-6 py-8">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <p class="text-sm font-semibold text-teal-600">BACK OFFICE</p>
            <h2 class="text-3xl font-bold mt-1">Kamar Rawat Inap</h2>
            <p class="text-slate-500 mt-2">Kelola kamar dan kapasitas tempat tidur rumah sakit.</p>
        </div>
        <a href="{{ route('admin.inpatient-rooms.create') }}"
           class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-3 rounded-xl font-semibold text-sm">
            + Tambah Kamar
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl bg-green-50 text-green-700 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 p-4 rounded-xl bg-red-50 text-red-700 border border-red-200">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-7">
        @foreach([
            ['Total Kamar', $totalRooms],
            ['Kamar Aktif', $activeRooms],
            ['Total Tempat Tidur', $totalBeds],
            ['Tempat Tidur Tersedia', $availableBeds],
            ['Tempat Tidur Terisi', $occupiedBeds],
        ] as $stat)
            <div class="bg-white border border-slate-200 rounded-2xl p-5">
                <p class="text-sm text-slate-500">{{ $stat[0] }}</p>
                <p class="text-2xl font-bold mt-2">{{ $stat[1] }}</p>
            </div>
        @endforeach
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        <div class="p-5 border-b">
            <h3 class="font-bold text-lg">Daftar Kamar</h3>
            <p class="text-sm text-slate-500 mt-1">Informasi kelas kamar, tarif, dan kapasitas.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="text-left p-4">Nomor Kamar</th>
                        <th class="text-left p-4">Nama Kamar</th>
                        <th class="text-left p-4">Kelas</th>
                        <th class="text-left p-4">Tarif / Hari</th>
                        <th class="text-center p-4">Tempat Tidur</th>
                        <th class="text-center p-4">Tersedia</th>
                        <th class="text-center p-4">Status</th>
                        <th class="text-center p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rooms as $room)
                        <tr class="hover:bg-slate-50">
                            <td class="p-4 font-bold">{{ $room->room_number }}</td>
                            <td class="p-4">{{ $room->room_name ?: '-' }}</td>
                            <td class="p-4">{{ $room->room_class }}</td>
                            <td class="p-4">Rp {{ number_format($room->daily_rate, 0, ',', '.') }}</td>
                            <td class="p-4 text-center">{{ $room->beds_count }}</td>
                            <td class="p-4 text-center">{{ $room->available_beds_count }}</td>
                            <td class="p-4 text-center">
                                @if($room->status === 'aktif')
                                    <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">Nonaktif</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.inpatient-rooms.show', $room) }}"
                                       class="px-3 py-2 rounded-lg bg-teal-50 text-teal-700 font-semibold">
                                        Detail
                                    </a>
                                    <a href="{{ route('admin.inpatient-rooms.edit', $room) }}"
                                       class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700 font-semibold">
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-10 text-center text-slate-500">
                                Belum ada kamar rawat inap. Silakan tambahkan kamar pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t">
            {{ $rooms->links() }}
        </div>
    </div>
</main>
</body>
</html>
