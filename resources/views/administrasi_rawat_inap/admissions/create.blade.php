<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penerimaan Rawat Inap</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

<div class="max-w-4xl mx-auto px-5 py-9">

    <div class="mb-7">
        <p class="text-xs font-bold tracking-widest text-teal-700 mb-2">
            SIMRS | UNIT RAWAT INAP
        </p>
        <h1 class="text-3xl font-bold">Penerimaan Pasien Rawat Inap</h1>
        <p class="text-sm text-slate-500 mt-2">
            Periksa data pasien dan tentukan kamar serta tempat tidur.
        </p>
    </div>

    <a href="{{ route('administrasi_rawat_inap.admissions.index') }}"
       class="inline-block mb-5 text-sm font-semibold text-teal-700 hover:underline">
        ← Kembali ke daftar rekomendasi
    </a>

    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
        <h2 class="font-bold text-lg mb-5">Informasi Pasien</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
            <div>
                <p class="text-slate-500 mb-1">Nama Pasien</p>
                <p class="font-semibold">{{ $patient->name }}</p>
            </div>

            <div>
                <p class="text-slate-500 mb-1">NIK</p>
                <p class="font-semibold">{{ $patient->nik ?? '-' }}</p>
            </div>

            <div>
                <p class="text-slate-500 mb-1">Tanggal Lahir</p>
                <p class="font-semibold">
                    {{ $patient->birth_date?->format('d-m-Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-slate-500 mb-1">Jenis Kelamin</p>
                <p class="font-semibold">{{ $patient->gender ?? '-' }}</p>
            </div>

            <div>
                <p class="text-slate-500 mb-1">Dokter Pemberi Rekomendasi</p>
                <p class="font-semibold">{{ $doctor->name ?? '-' }}</p>
            </div>

            <div>
                <p class="text-slate-500 mb-1">Sumber Rekomendasi</p>
                <p class="font-semibold">
                    {{ $sourceType === 'igd' ? 'Instalasi Gawat Darurat' : 'Rawat Jalan' }}
                </p>
            </div>
        </div>

        <div class="mt-5 border-t border-slate-100 pt-5">
            <p class="text-slate-500 text-sm mb-1">Diagnosis Dokter</p>
            <p class="font-semibold">{{ $diagnosis ?: 'Belum diisi' }}</p>
        </div>

        @if($sourceType === 'rawat_jalan')
            <div class="mt-4">
                <p class="text-slate-500 text-sm mb-1">Alasan Rekomendasi Rawat Inap</p>
                <p class="text-sm">
                    {{ $source->inpatient_recommendation_notes ?: '-' }}
                </p>
            </div>
        @endif
    </div>

    <form method="POST"
          action="{{ route('administrasi_rawat_inap.admissions.store', ['sourceType' => $sourceType, 'sourceId' => $sourceId]) }}"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

        @csrf

        <h2 class="font-bold text-lg mb-5">Penempatan Kamar</h2>

        <div class="mb-5">
            <label for="attending_doctor_id" class="block text-sm font-semibold mb-2">
                Dokter Penanggung Jawab Rawat Inap (DPJP)
            </label>

            <select name="attending_doctor_id"
                    id="attending_doctor_id"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100">

                <option value="">-- Pilih dokter penanggung jawab --</option>

                @foreach($inpatientDoctors as $inpatientDoctor)
                    <option value="{{ $inpatientDoctor->id }}"
                        {{ old('attending_doctor_id') == $inpatientDoctor->id ? 'selected' : '' }}>
                        {{ $inpatientDoctor->name }}
                    </option>
                @endforeach
            </select>

            @if($inpatientDoctors->isEmpty())
                <p class="text-sm text-red-600 mt-2">
                    Belum ada akun dokter rawat inap. Silakan buat akun dengan role dokter_rawat_inap terlebih dahulu.
                </p>
            @else
                <p class="text-xs text-slate-500 mt-2">
                    Pilih dokter yang akan bertanggung jawab atas pemeriksaan dan visite pasien selama rawat inap.
                </p>
            @endif
        </div>

        <div class="mb-5">
            <label for="bed_id" class="block text-sm font-semibold mb-2">
                Pilih Kamar dan Tempat Tidur
            </label>

            <select name="bed_id" id="bed_id" required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                <option value="">-- Pilih tempat tidur tersedia --</option>

                @foreach($beds as $bed)
                    <option value="{{ $bed->id }}"
                        {{ old('bed_id') == $bed->id ? 'selected' : '' }}>
                        Kamar {{ $bed->room->room_number }}
                        @if($bed->room->room_name)
                            - {{ $bed->room->room_name }}
                        @endif
                        | Kelas {{ $bed->room->room_class }}
                        | Tempat Tidur {{ $bed->bed_number }}
                        | Rp {{ number_format((float) $bed->room->daily_rate, 0, ',', '.') }}/hari
                    </option>
                @endforeach
            </select>

            @if($beds->isEmpty())
                <p class="text-sm text-red-600 mt-2">
                    Belum ada tempat tidur tersedia. Silakan periksa pengelolaan kamar dan tempat tidur.
                </p>
            @else
                <p class="text-xs text-slate-500 mt-2">
                    Hanya kamar aktif dengan tempat tidur berstatus tersedia yang ditampilkan.
                </p>
            @endif
        </div>

        <div class="mb-6">
            <label for="admission_notes" class="block text-sm font-semibold mb-2">
                Catatan Administrasi
            </label>

            <textarea name="admission_notes" id="admission_notes" rows="4"
                      class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100"
                      placeholder="Catatan tambahan penerimaan pasien...">{{ old('admission_notes') }}</textarea>
        </div>

        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('administrasi_rawat_inap.admissions.index') }}"
               class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                {{ $beds->isEmpty() || $inpatientDoctors->isEmpty() ? 'disabled' : '' }}                   
                    onclick="return confirm('Apakah data penerimaan dan penempatan tempat tidur sudah benar?')"
                    class="rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-800 disabled:opacity-50 disabled:cursor-not-allowed">
                Simpan Penerimaan
            </button>
        </div>
    </form>

</div>
</body>
</html>
