<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kamar - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800">

<nav class="bg-white border-b px-6 py-4">
    <div class="max-w-6xl mx-auto flex justify-between items-center">
        <div>
            <h1 class="font-bold text-xl">SIMRS</h1>
            <p class="text-xs text-slate-500">Detail Kamar Rawat Inap</p>
        </div>
        <a href="{{ route('admin.inpatient-rooms.index') }}"
           class="px-4 py-2 bg-slate-100 rounded-lg text-sm font-semibold">
            Daftar Kamar
        </a>
    </div>
</nav>

<main class="max-w-6xl mx-auto px-6 py-8">

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl bg-green-50 text-green-700 border border-green-200">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="mb-5 p-4 rounded-xl bg-red-50 text-red-700 border border-red-200">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-red-50 text-red-700 border border-red-200">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white border rounded-2xl p-6 mb-7">
        <div class="flex flex-col sm:flex-row sm:justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-teal-600">INFORMASI KAMAR</p>
                <h2 class="text-3xl font-bold mt-1">{{ $room->room_number }}</h2>
                <p class="text-slate-500 mt-1">{{ $room->room_name ?: 'Kamar Rawat Inap' }}</p>
            </div>
            <a href="{{ route('admin.inpatient-rooms.edit', $room) }}"
               class="self-start px-5 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold text-sm">
                Edit Kamar
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mt-7">
            <div>
                <p class="text-sm text-slate-500">Kelas</p>
                <p class="font-bold mt-1">{{ $room->room_class }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Lantai</p>
                <p class="font-bold mt-1">{{ $room->floor ?: '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Tarif per Hari</p>
                <p class="font-bold mt-1">Rp {{ number_format($room->daily_rate, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Status Kamar</p>
                <p class="font-bold mt-1">{{ ucfirst($room->status) }}</p>
            </div>
        </div>

        @if($room->notes)
            <div class="mt-5 pt-5 border-t">
                <p class="text-sm text-slate-500">Catatan</p>
                <p class="mt-1">{{ $room->notes }}</p>
            </div>
        @endif
    </div>

    <div class="bg-white border rounded-2xl p-6 mb-7">
        <h3 class="text-lg font-bold">Tambah Tempat Tidur</h3>
        <p class="text-sm text-slate-500 mt-1 mb-5">Tempat tidur baru akan otomatis berstatus tersedia.</p>

        <form action="{{ route('admin.inpatient-rooms.beds.store', $room) }}" method="POST"
              class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-sm font-semibold mb-2">Nomor Tempat Tidur *</label>
                <input type="text" name="bed_number" required maxlength="30"
                       value="{{ old('bed_number') }}"
                       placeholder="Contoh: BED-01"
                       class="w-full border rounded-xl px-4 py-3">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-2">Catatan</label>
                <input type="text" name="notes" value="{{ old('notes') }}"
                       class="w-full border rounded-xl px-4 py-3">
            </div>
            <button type="submit"
                    class="px-5 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold">
                + Tambah Tempat Tidur
            </button>
        </form>
    </div>

    <div class="bg-white border rounded-2xl overflow-hidden">
        <div class="p-5 border-b">
            <h3 class="text-lg font-bold">Daftar Tempat Tidur</h3>
            <p class="text-sm text-slate-500 mt-1">Atur ketersediaan tempat tidur di kamar ini.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="text-left p-4">Nomor</th>
                        <th class="text-left p-4">Catatan</th>
                        <th class="text-left p-4">Status</th>
                        <th class="text-left p-4">Ubah Status</th>
                        <th class="text-center p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($room->beds as $bed)
                        <tr>
                            <td class="p-4 font-bold">{{ $bed->bed_number }}</td>
                            <td class="p-4">{{ $bed->notes ?: '-' }}</td>
                            <td class="p-4">
                                @if($bed->status === 'tersedia')
                                    <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">Tersedia</span>
                                @elseif($bed->status === 'terisi')
                                    <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 text-xs font-semibold">Terisi</span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">Perawatan</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($bed->status !== 'terisi')
                                    <form action="{{ route('admin.inpatient-rooms.beds.update', [$room, $bed]) }}"
                                          method="POST" class="flex flex-wrap gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="border rounded-lg px-3 py-2">
                                            <option value="tersedia" @selected($bed->status === 'tersedia')>Tersedia</option>
                                            <option value="perawatan" @selected($bed->status === 'perawatan')>Perawatan</option>
                                        </select>
                                        <button class="px-3 py-2 bg-teal-600 text-white rounded-lg">Simpan</button>
                                    </form>
                                @else
                                    <span class="text-slate-400 text-xs">Diatur melalui proses rawat inap</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                @if($bed->status !== 'terisi')
                                    <form action="{{ route('admin.inpatient-rooms.beds.destroy', [$room, $bed]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus tempat tidur ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-slate-400 text-xs">Tidak tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-slate-500">
                                Belum ada tempat tidur di kamar ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</main>
</body>
</html>
