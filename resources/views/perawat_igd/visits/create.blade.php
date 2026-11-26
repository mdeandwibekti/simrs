<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pasien IGD</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">

<main class="max-w-4xl mx-auto p-6">

    <a href="{{ route('perawat_igd.dashboard') }}"
       class="text-teal-700 font-semibold text-sm">
        ← Kembali ke Dashboard
    </a>

    <div class="mt-5 mb-6">
        <h1 class="text-2xl font-bold">Pendaftaran Pasien IGD</h1>
        <p class="text-slate-500 mt-1">Masukkan identitas dan keluhan awal pasien.</p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5">
            <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('perawat_igd.visits.store') }}"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
        @csrf

        <section>
            <h2 class="font-bold text-lg mb-4">Identitas Pasien</h2>

            <label class="block text-sm font-semibold mb-2">Jenis Pendaftaran</label>
            <select name="patient_mode" id="patient_mode"
                    class="w-full border border-slate-300 rounded-xl p-3"
                    required>
                <option value="existing" {{ old('patient_mode', 'existing') === 'existing' ? 'selected' : '' }}>
                    Pasien sudah terdaftar
                </option>
                <option value="new" {{ old('patient_mode') === 'new' ? 'selected' : '' }}>
                    Pasien baru
                </option>
            </select>
        </section>

        <section id="existing_patient">
            <label class="block text-sm font-semibold mb-2">Pilih Pasien</label>
            <select name="patient_id"
                    class="w-full border border-slate-300 rounded-xl p-3">
                <option value="">-- Pilih pasien --</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}"
                        {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                        {{ $patient->nik }} - {{ $patient->name }}
                    </option>
                @endforeach
            </select>

            @if($patients->isEmpty())
                <p class="text-sm text-amber-700 mt-2">
                    Belum ada data pasien. Pilih pendaftaran pasien baru.
                </p>
            @endif
        </section>

        <section id="new_patient" class="hidden space-y-4">
            <h3 class="font-semibold text-slate-700">Data Pasien Baru</h3>

            <div>
                <label class="block text-sm font-semibold mb-2">NIK</label>
                <input name="nik" value="{{ old('nik') }}" maxlength="16"
                       inputmode="numeric"
                       class="w-full border border-slate-300 rounded-xl p-3"
                       placeholder="16 digit NIK">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
                <input name="name" value="{{ old('name') }}"
                       class="w-full border border-slate-300 rounded-xl p-3">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-2">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                           max="{{ now()->toDateString() }}"
                           class="w-full border border-slate-300 rounded-xl p-3">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Jenis Kelamin</label>
                    <select name="gender" class="w-full border border-slate-300 rounded-xl p-3">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" {{ old('gender') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('gender') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-2">Nomor Telepon</label>
                    <input name="phone" value="{{ old('phone') }}"
                           class="w-full border border-slate-300 rounded-xl p-3">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Golongan Darah</label>
                    <select name="blood_type" class="w-full border border-slate-300 rounded-xl p-3">
                        <option value="">Belum diketahui</option>
                        @foreach(['A','B','AB','O'] as $blood)
                            <option value="{{ $blood }}" {{ old('blood_type') === $blood ? 'selected' : '' }}>
                                {{ $blood }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Alamat</label>
                <textarea name="address" rows="2"
                          class="w-full border border-slate-300 rounded-xl p-3">{{ old('address') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Riwayat Alergi</label>
                <textarea name="allergies" rows="2"
                          class="w-full border border-slate-300 rounded-xl p-3"
                          placeholder="Tuliskan alergi yang diketahui atau kosongkan jika belum diketahui">{{ old('allergies') }}</textarea>
            </div>
        </section>

        <section class="border-t border-slate-200 pt-5 space-y-4">
            <h2 class="font-bold text-lg">Informasi Kedatangan</h2>

            <div>
                <label class="block text-sm font-semibold mb-2">Keluhan Utama</label>
                <textarea name="chief_complaint" rows="4" required
                          class="w-full border border-slate-300 rounded-xl p-3"
                          placeholder="Tuliskan keluhan utama pasien">{{ old('chief_complaint') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Catatan Pendaftaran</label>
                <textarea name="notes" rows="2"
                          class="w-full border border-slate-300 rounded-xl p-3"
                          placeholder="Catatan tambahan jika ada">{{ old('notes') }}</textarea>
            </div>
        </section>

        <button type="submit"
                class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-xl p-3">
            Simpan Pendaftaran IGD
        </button>
    </form>
</main>

<script>
    const mode = document.getElementById('patient_mode');
    const existing = document.getElementById('existing_patient');
    const newPatient = document.getElementById('new_patient');

    function togglePatientMode() {
        const isNew = mode.value === 'new';

        existing.classList.toggle('hidden', isNew);
        newPatient.classList.toggle('hidden', !isNew);

        existing.querySelector('select').disabled = isNew;

        newPatient.querySelectorAll('input, select, textarea').forEach(field => {
            field.disabled = !isNew;
        });
    }

    mode.addEventListener('change', togglePatientMode);
    togglePatientMode();
</script>

</body>
</html>
