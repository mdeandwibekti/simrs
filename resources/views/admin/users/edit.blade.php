<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Akun Petugas - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

<div class="max-w-3xl mx-auto px-5 py-10">

    <div class="mb-7">
        <a href="{{ route('admin.users.index') }}" class="text-sm text-teal-700 font-semibold">
            ← Kembali ke daftar petugas
        </a>
        <h1 class="text-3xl font-bold mt-4">Edit Akun Petugas</h1>
        <p class="text-sm text-slate-500 mt-2">
            Perbarui identitas dan hak akses petugas.
        </p>
    </div>

    @if($errors->any())
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user) }}"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
            <input type="text" name="name"
                   value="{{ old('name', $user->name) }}" required
                   class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Email</label>
            <input type="email" name="email"
                   value="{{ old('email', $user->email) }}" required
                   class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Role / Jabatan</label>
            <select name="role" id="role" required
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm"
                    @disabled($user->id === auth()->id())>
                @foreach($roles as $role)
                    <option value="{{ $role }}"
                        @selected(old('role', $user->role) === $role)>
                        {{ ucwords(str_replace('_', ' ', $role)) }}
                    </option>
                @endforeach
            </select>

            @if($user->id === auth()->id())
                <input type="hidden" name="role" value="{{ $user->role }}">
                <p class="text-xs text-amber-700 mt-2">
                    Role akun yang sedang digunakan tidak dapat diubah.
                </p>
            @endif
        </div>

        <div id="specialization-wrapper" class="hidden">
            <label class="block text-sm font-semibold mb-2">Spesialisasi Dokter Poli</label>
            <select name="specialization" id="specialization"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm">
                <option value="">Pilih spesialisasi</option>
                @foreach($specializations as $specialization)
                    <option value="{{ $specialization }}"
                        @selected(old('specialization', $user->specialization) === $specialization)>
                        {{ ucwords(str_replace('-', ' ', $specialization)) }}
                    </option>
                @endforeach
            </select>
            <p class="text-xs text-slate-500 mt-2">
                Hanya diwajibkan untuk dokter poli.
            </p>
        </div>

        <div class="border-t border-slate-100 pt-5">
            <h2 class="font-bold mb-1">Ubah Password</h2>
            <p class="text-xs text-slate-500 mb-4">
                Kosongkan jika password tidak ingin diubah.
            </p>

            <div class="space-y-4">
                <input type="password" name="password" minlength="8"
                       placeholder="Password baru"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm">

                <input type="password" name="password_confirmation" minlength="8"
                       placeholder="Konfirmasi password baru"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-3">
            <a href="{{ route('admin.users.index') }}"
               class="px-5 py-3 rounded-xl bg-slate-100 text-sm font-semibold">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    const roleSelect = document.getElementById('role');
    const wrapper = document.getElementById('specialization-wrapper');
    const specialization = document.getElementById('specialization');

    function toggleSpecialization() {
        const isDoctor = roleSelect.value === 'dokter';

        wrapper.classList.toggle('hidden', !isDoctor);
        specialization.required = isDoctor;

        if (!isDoctor) {
            specialization.value = '';
        }
    }

    roleSelect.addEventListener('change', toggleSpecialization);
    toggleSpecialization();
</script>

</body>
</html>
