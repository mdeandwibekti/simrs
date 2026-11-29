<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Pasien Pulang | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">

<div class="max-w-5xl mx-auto px-5 py-8">

    <!-- Header -->
    <div class="mb-7">
        <p class="text-xs font-bold tracking-widest text-teal-700 mb-2">
            SIMRS | DOKTER RAWAT INAP
        </p>

        <h1 class="text-3xl font-bold">
            Pengajuan Pasien Pulang
        </h1>

        <p class="text-sm text-slate-500 mt-2">
            Dokumentasikan evaluasi akhir pasien sebelum mengajukan kepulangan.
        </p>
    </div>

    <!-- Kembali -->
    <a href="{{ route('dokter_rawat_inap.patients.show', $admission->id) }}"
       class="inline-block mb-5 text-sm font-semibold text-teal-700 hover:underline">
        ← Kembali ke detail pasien
    </a>

    <!-- Error -->
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold mb-2">Terdapat kesalahan:</p>

            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Informasi Pasien -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">

        <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
            <div>
                <p class="text-xs font-bold tracking-wider text-teal-700 mb-2">
                    NOMOR RAWAT INAP
                </p>

                <h2 class="text-xl font-bold">
                    {{ $admission->admission_number }}
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Terdaftar sejak
                    {{ $admission->admitted_at?->format('d-m-Y H:i') ?? '-' }}
                </p>
            </div>

            <span class="inline-flex rounded-full bg-green-100 px-3 py-1.5 text-xs font-bold text-green-700">
                Sedang Dirawat
            </span>
        </div>

        <div class="border-t border-slate-100 pt-6">

            <h3 class="font-bold text-lg mb-4">
                Identitas Pasien
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 text-sm">

                <div>
                    <p class="text-slate-500 mb-1">Nama Pasien</p>
                    <p class="font-semibold">
                        {{ $admission->patient->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500 mb-1">NIK</p>
                    <p class="font-semibold">
                        {{ $admission->patient->nik ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500 mb-1">Jenis Kelamin</p>
                    <p class="font-semibold">
                        {{ $admission->patient->gender ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500 mb-1">Tanggal Lahir</p>
                    <p class="font-semibold">
                        {{ $admission->patient->birth_date?->format('d-m-Y') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500 mb-1">Ruangan</p>
                    <p class="font-semibold">
                        {{ $admission->room->room_name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500 mb-1">Nomor Bed</p>
                    <p class="font-semibold">
                        {{ $admission->bed->bed_number ?? '-' }}
                    </p>
                </div>

            </div>
        </div>

        <div class="border-t border-slate-100 mt-6 pt-6">

            <h3 class="font-bold text-lg mb-4">
                Informasi Perawatan
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">

                <div>
                    <p class="text-slate-500 mb-1">Dokter Penanggung Jawab</p>
                    <p class="font-semibold">
                        {{ $admission->attendingDoctor->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500 mb-1">Diagnosis Masuk</p>
                    <p class="font-semibold">
                        {{ $admission->diagnosis ?: '-' }}
                    </p>
                </div>

            </div>
        </div>

    </section>

    <!-- Form Pengajuan Pulang -->
    <form method="POST"
          action="{{ route('dokter_rawat_inap.discharges.store', $admission->id) }}"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

        @csrf

        <h2 class="text-lg font-bold mb-2">
            Evaluasi Akhir Medis
        </h2>

        <p class="text-sm text-slate-500 mb-6">
            Lengkapi informasi medis sebelum mengajukan kepulangan pasien.
        </p>

        <div class="space-y-6">

            <!-- Diagnosis akhir -->
            <div>
                <label for="final_diagnosis"
                       class="block text-sm font-semibold mb-2">
                    Diagnosis Akhir
                    <span class="text-red-500">*</span>
                </label>

                <textarea
                    name="final_diagnosis"
                    id="final_diagnosis"
                    rows="3"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100"
                    placeholder="Masukkan diagnosis akhir pasien..."
                >{{ old('final_diagnosis', $admission->final_diagnosis) }}</textarea>
            </div>

            <!-- Kondisi pasien -->
            <div>
                <label for="discharge_condition"
                       class="block text-sm font-semibold mb-2">
                    Kondisi Pasien Saat Akan Pulang
                    <span class="text-red-500">*</span>
                </label>

                <select
                    name="discharge_condition"
                    id="discharge_condition"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100">

                    <option value="">Pilih kondisi pasien</option>

                    <option value="membaik"
                        @selected(old('discharge_condition', $admission->discharge_condition) === 'membaik')>
                        Membaik
                    </option>

                    <option value="sembuh"
                        @selected(old('discharge_condition', $admission->discharge_condition) === 'sembuh')>
                        Sembuh
                    </option>

                    <option value="dirujuk"
                        @selected(old('discharge_condition', $admission->discharge_condition) === 'dirujuk')>
                        Dirujuk ke fasilitas kesehatan lain
                    </option>

                    <option value="meninggal"
                        @selected(old('discharge_condition', $admission->discharge_condition) === 'meninggal')>
                        Meninggal
                    </option>

                </select>
            </div>

            <!-- Ringkasan medis -->
            <div>
                <label for="discharge_summary"
                       class="block text-sm font-semibold mb-2">
                    Ringkasan Medis Pasien Pulang
                    <span class="text-red-500">*</span>
                </label>

                <p class="text-xs text-slate-500 mb-2">
                    Ringkasan kondisi pasien, tindakan, terapi, dan hasil perawatan.
                </p>

                <textarea
                    name="discharge_summary"
                    id="discharge_summary"
                    rows="5"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100"
                    placeholder="Tuliskan ringkasan medis pasien selama menjalani rawat inap..."
                >{{ old('discharge_summary', $admission->discharge_summary) }}</textarea>
            </div>

            <!-- Instruksi pulang -->
            <div>
                <label for="discharge_instructions"
                       class="block text-sm font-semibold mb-2">
                    Instruksi dan Anjuran Setelah Pulang
                </label>

                <p class="text-xs text-slate-500 mb-2">
                    Aturan obat, kontrol ulang, pola makan, aktivitas, dan anjuran lainnya.
                </p>

                <textarea
                    name="discharge_instructions"
                    id="discharge_instructions"
                    rows="4"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-100"
                    placeholder="Tuliskan instruksi dan anjuran setelah pasien pulang..."
                >{{ old('discharge_instructions', $admission->discharge_instructions) }}</textarea>
            </div>

        </div>

        <!-- Informasi -->
        <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4">
            <div class="flex gap-3">

                <div class="text-amber-600 text-lg">
                    ℹ
                </div>

                <div class="text-sm text-amber-800">

                    <p class="font-bold mb-1">
                        Informasi Proses Kepulangan
                    </p>

                    <p>
                        Pengajuan ini akan diteruskan kepada administrasi rawat inap.
                        Status pasien berubah menjadi menunggu konfirmasi kepulangan.
                        Tempat tidur belum dibebaskan sampai administrasi melakukan
                        konfirmasi kepulangan.
                    </p>

                </div>
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex flex-wrap justify-end gap-3 mt-8 pt-6 border-t border-slate-100">

            <a href="{{ route('dokter_rawat_inap.patients.show', $admission->id) }}"
               class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Batal
            </a>

            <button
                type="submit"
                onclick="return confirm('Apakah Anda yakin ingin mengajukan kepulangan pasien ini?')"
                class="rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">
                Ajukan Kepulangan Pasien
            </button>

        </div>

    </form>

    <!-- Footer -->
    <footer class="text-center text-xs text-slate-400 mt-8">
        &copy; {{ date('Y') }} SIMRS. Sistem Informasi Manajemen Rumah Sakit.
    </footer>

</div>

</body>
</html>
