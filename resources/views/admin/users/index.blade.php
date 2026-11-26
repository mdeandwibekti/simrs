<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Akun Petugas - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

<div class="max-w-7xl mx-auto px-5 py-9">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-bold tracking-widest text-teal-700 mb-2">ADMINISTRATOR</p>
            <h1 class="text-3xl font-bold">Manajemen Akun Petugas</h1>
            <p class="text-sm text-slate-500 mt-2">
                Kelola akun petugas dan hak akses pelayanan SIMRS.
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.dashboard') }}"
               class="px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-semibold">
                Kembali
            </a>
            <a href="{{ route('admin.users.create') }}"
               class="px-5 py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold">
                + Tambah Petugas
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-xl bg-green-50 border border-green-200 text-green-700 p-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-700 p-4 text-sm">
            Ada kesalahan pada data yang dikirim.
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 mb-6">
        <form method="GET" action="{{ route('admin.users.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-3">

            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari nama atau email..."
                   class="border border-slate-200 rounded-xl px-4 py-3 text-sm">

            <select name="role"
                    class="border border-slate-200 rounded-xl px-4 py-3 text-sm">
                <option value="">Semua Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role }}" @selected(request('role') === $role)>
                        {{ ucwords(str_replace('_', ' ', $role)) }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button class="flex-1 rounded-xl bg-teal-700 text-white font-semibold text-sm">
                    Cari
                </button>
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-3 rounded-xl bg-slate-100 text-sm font-semibold">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h2 class="font-bold">Daftar Akun Petugas</h2>
            <p class="text-xs text-slate-500 mt-1">
                Total {{ $users->total() }} akun petugas
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama Petugas</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Spesialisasi</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $index => $user)
                        <tr class="hover:bg-teal-50/40">
                            <td class="px-6 py-4 text-slate-500">
                                {{ $users->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 font-semibold">
                                {{ $user->name }}
                                @if($user->id === auth()->id())
                                    <span class="text-xs text-teal-700">(Anda)</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full bg-teal-50 text-teal-800 px-3 py-1 text-xs font-semibold">
                                    {{ ucwords(str_replace('_', ' ', $user->role)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $user->specialization
                                    ? ucwords(str_replace('-', ' ', $user->specialization))
                                    : '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="inline-block px-4 py-2 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 font-semibold text-xs">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                Belum ada akun petugas yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>

</div>
</body>
</html>
