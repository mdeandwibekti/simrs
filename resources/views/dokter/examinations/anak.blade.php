
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pemeriksaan Dokter Anak - SIMRS</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: #f3f7f7;
        }

        .card {
            background: white;
            border-radius: 18px;
            border: 1px solid #dbe7e7;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            color: #087f7b;
            font-weight: 700;
            font-size: 18px;
        }

        .label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #334155;
        }

        .input {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 11px 13px;
            outline: none;
            background: white;
        }

        .input:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.10);
        }

        textarea.input {
            resize: vertical;
            min-height: 100px;
        }

        .vital-card {
            border: 1px solid #dbe7e7;
            border-radius: 12px;
            padding: 14px;
            background: #f8fbfb;
        }

        .vital-label {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .vital-value {
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        .error-text {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<div class="min-h-screen py-8">

    <div class="max-w-5xl mx-auto px-4">

        {{-- HEADER --}}
        <div class="mb-6">

            <a
                href="{{ route('dokter.patients.index') }}"
                class="inline-flex items-center gap-2 text-sm text-teal-700 hover:text-teal-900 mb-4"
            >
                ← Kembali ke Daftar Pasien
            </a>

            <div class="card p-6">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <p class="text-sm text-slate-500 mb-1">
                            Pemeriksaan Dokter
                        </p>

                        <h1 class="text-2xl font-bold text-slate-800">
                            Dokter Anak
                        </h1>

                        <p class="text-slate-500 mt-1">
                            Pemeriksaan pasien berdasarkan hasil pemeriksaan awal perawat.
                        </p>
                    </div>

                    <div class="bg-teal-50 border border-teal-100 rounded-xl px-5 py-3">
                        <p class="text-xs text-teal-700">
                            Status Kunjungan
                        </p>

                        <p class="font-bold text-teal-800 mt-1">
                            {{ ucfirst($visit->status) }}
                        </p>
                    </div>

                </div>

            </div>
        </div>


        {{-- PESAN ERROR VALIDASI --}}
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-6">

                <h3 class="font-bold mb-2">
                    Terdapat kesalahan pada formulir:
                </h3>

                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif


        {{-- DATA PASIEN --}}
        <div class="card p-6 mb-6">

            <div class="section-title mb-5">
                👤 Data Pasien
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-sm text-slate-500">
                        Nama Pasien
                    </p>

                    <p class="font-semibold text-slate-800 mt-1">
                        {{ $patient->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">
                        NIK
                    </p>

                    <p class="font-semibold text-slate-800 mt-1">
                        {{ $patient->nik ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">
                        Jenis Kelamin
                    </p>

                    <p class="font-semibold text-slate-800 mt-1">
                        {{ $patient->gender ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">
                        Tanggal Lahir
                    </p>

                    <p class="font-semibold text-slate-800 mt-1">
                        {{ $patient->birth_date
                            ? \Carbon\Carbon::parse($patient->birth_date)->format('d-m-Y')
                            : '-' }}
                    </p>
                </div>

            </div>

        </div>


        {{-- HASIL PEMERIKSAAN PERAWAT --}}
        <div class="card p-6 mb-6">

            <div class="flex items-center justify-between gap-3 mb-2">

                <div>
                    <div class="section-title">
                        🩺 Hasil Pemeriksaan Awal Perawat
                    </div>

                    <p class="text-sm text-slate-500 mt-1">
                        Data berikut diambil otomatis dari pemeriksaan awal perawat.
                    </p>
                </div>

                <span class="hidden md:inline-block text-xs bg-green-100 text-green-700 px-3 py-2 rounded-full">
                    Data Otomatis
                </span>

            </div>

            @php
                $nursing = $visit->nursingAssessment;
            @endphp

            @if($nursing)

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">

                    <div class="vital-card">
                        <div class="vital-label">Tekanan Darah</div>
                        <div class="vital-value">
                            {{ $nursing->blood_pressure ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500">mmHg</div>
                    </div>

                    <div class="vital-card">
                        <div class="vital-label">Gula Darah</div>
                        <div class="vital-value">
                            {{ $nursing->blood_sugar ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500">mg/dL</div>
                    </div>

                    <div class="vital-card">
                        <div class="vital-label">Berat Badan</div>
                        <div class="vital-value">
                            {{ $nursing->weight ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500">kg</div>
                    </div>

                    <div class="vital-card">
                        <div class="vital-label">Tinggi Badan</div>
                        <div class="vital-value">
                            {{ $nursing->height ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500">cm</div>
                    </div>

                    <div class="vital-card">
                        <div class="vital-label">Suhu Tubuh</div>
                        <div class="vital-value">
                            {{ $nursing->temperature ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500">°C</div>
                    </div>

                    <div class="vital-card">
                        <div class="vital-label">Denyut Nadi</div>
                        <div class="vital-value">
                            {{ $nursing->pulse ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500">bpm</div>
                    </div>

                    <div class="vital-card">
                        <div class="vital-label">Frekuensi Napas</div>
                        <div class="vital-value">
                            {{ $nursing->respiratory_rate ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500">x/menit</div>
                    </div>

                    <div class="vital-card">
                        <div class="vital-label">Saturasi Oksigen</div>
                        <div class="vital-value">
                            {{ $nursing->oxygen_saturation ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500">%</div>
                    </div>

                </div>

                <div class="mt-5">

                    <label class="label">
                        Keluhan dari Perawat
                    </label>

                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-slate-700">
                        {{ $nursing->complaint ?: '-' }}
                    </div>

                </div>

                <div class="mt-4">

                    <label class="label">
                        Catatan Perawat
                    </label>

                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-slate-700">
                        {{ $nursing->notes ?: '-' }}
                    </div>

                </div>

                @if($nursing->nurse)
                    <div class="mt-4 text-sm text-slate-500">
                        Diperiksa oleh:

                        <span class="font-semibold text-slate-700">
                            {{ $nursing->nurse->name }}
                        </span>
                    </div>
                @endif

            @else

                <div class="mt-5 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl p-4">
                    Pemeriksaan awal perawat belum tersedia.
                </div>

            @endif

        </div>


        {{-- FORM DOKTER --}}
        <form
            action="{{ route('dokter.examinations.store', ['patient' => $patient->id]) }}"
            method="POST"
        >

            @csrf


            {{-- PEMERIKSAAN DOKTER --}}
            <div class="card p-6 mb-6">

                <div class="section-title mb-5">
                    👨‍⚕️ Pemeriksaan Dokter Anak
                </div>


                {{-- TANGGAL PEMERIKSAAN --}}
                <div class="mb-5">

                    <label class="label">
                        Tanggal Pemeriksaan
                    </label>

                    <input
                        type="date"
                        name="examination_date"
                        value="{{ old('examination_date', now()->format('Y-m-d')) }}"
                        class="input"
                        required
                    >

                    @error('examination_date')
                        <p class="error-text">{{ $message }}</p>
                    @enderror

                </div>


                {{-- KELUHAN UTAMA --}}
                <div class="mb-5">

                    <label class="label">
                        Keluhan Utama
                    </label>

                    <textarea
                        name="chief_complaint"
                        class="input"
                        placeholder="Tuliskan keluhan utama pasien..."
                    >{{ old('chief_complaint', $nursing->complaint ?? '') }}</textarea>

                    @error('chief_complaint')
                        <p class="error-text">{{ $message }}</p>
                    @enderror

                </div>


                {{-- RIWAYAT PENYAKIT --}}
                <div class="mb-5">

                    <label class="label">
                        Riwayat Penyakit
                    </label>

                    <textarea
                        name="medical_history"
                        class="input"
                        placeholder="Riwayat penyakit atau keluhan sebelumnya..."
                    >{{ old('medical_history') }}</textarea>

                </div>


                {{-- RIWAYAT KELAHIRAN --}}
                <div class="mb-5">

                    <label class="label">
                        Riwayat Kelahiran
                    </label>

                    <textarea
                        name="birth_history"
                        class="input"
                        placeholder="Contoh: lahir normal, prematur, berat lahir..."
                    >{{ old('birth_history') }}</textarea>

                </div>


                {{-- RIWAYAT IMUNISASI --}}
                <div class="mb-5">

                    <label class="label">
                        Riwayat Imunisasi
                    </label>

                    <textarea
                        name="immunization_history"
                        class="input"
                        placeholder="Tuliskan riwayat imunisasi anak..."
                    >{{ old('immunization_history') }}</textarea>

                </div>


                {{-- PERTUMBUHAN --}}
                <div class="mb-5">

                    <div class="section-title mb-4">
                        📊 Pertumbuhan dan Perkembangan
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="label">
                                Berat Badan (kg)
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                name="weight"
                                value="{{ old('weight', $nursing->weight ?? '') }}"
                                class="input"
                                placeholder="Contoh: 25"
                            >
                        </div>

                        <div>
                            <label class="label">
                                Tinggi / Panjang Badan (cm)
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                name="height"
                                value="{{ old('height', $nursing->height ?? '') }}"
                                class="input"
                                placeholder="Contoh: 120"
                            >
                        </div>

                        <div>
                            <label class="label">
                                Lingkar Kepala (cm)
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                name="head_circumference"
                                value="{{ old('head_circumference') }}"
                                class="input"
                                placeholder="Contoh: 50"
                            >
                        </div>

                        <div>
                            <label class="label">
                                Suhu Tubuh (°C)
                            </label>

                            <input
                                type="number"
                                step="0.1"
                                name="temperature"
                                value="{{ old('temperature', $nursing->temperature ?? '') }}"
                                class="input"
                                placeholder="Contoh: 37.2"
                            >
                        </div>

                        <div>
                            <label class="label">
                                Denyut Nadi (bpm)
                            </label>

                            <input
                                type="number"
                                name="pulse"
                                value="{{ old('pulse', $nursing->pulse ?? '') }}"
                                class="input"
                                placeholder="Contoh: 88"
                            >
                        </div>

                        <div>
                            <label class="label">
                                Frekuensi Pernapasan
                            </label>

                            <input
                                type="number"
                                name="respiratory_rate"
                                value="{{ old('respiratory_rate', $nursing->respiratory_rate ?? '') }}"
                                class="input"
                                placeholder="Contoh: 20"
                            >
                        </div>

                    </div>

                </div>


                {{-- TUMBUH KEMBANG --}}
                <div class="mb-5">

                    <label class="label">
                        Pertumbuhan dan Perkembangan
                    </label>

                    <textarea
                        name="growth_development"
                        class="input"
                        placeholder="Penilaian pertumbuhan dan perkembangan anak..."
                    >{{ old('growth_development') }}</textarea>

                </div>


                {{-- PEMERIKSAAN FISIK --}}
                <div class="mb-5">

                    <label class="label">
                        Pemeriksaan Fisik
                    </label>

                    <textarea
                        name="physical_examination"
                        class="input"
                        placeholder="Tuliskan hasil pemeriksaan fisik..."
                    >{{ old('physical_examination') }}</textarea>

                </div>

            </div>


            {{-- DIAGNOSIS DAN TINDAKAN --}}
            <div class="card p-6 mb-6">

                <div class="section-title mb-5">
                    📝 Diagnosis dan Tindakan
                </div>

                <div class="mb-5">

                    <label class="label">
                        Diagnosis
                    </label>

                    <textarea
                        name="diagnosis"
                        class="input"
                        placeholder="Tuliskan diagnosis pasien..."
                    >{{ old('diagnosis') }}</textarea>

                    @error('diagnosis')
                        <p class="error-text">{{ $message }}</p>
                    @enderror

                </div>

                <div class="mb-5">

                    <label class="label">
                        Tindakan / Terapi
                    </label>

                    <textarea
                        name="treatment"
                        class="input"
                        placeholder="Tuliskan tindakan atau terapi yang diberikan..."
                    >{{ old('treatment') }}</textarea>

                    @error('treatment')
                        <p class="error-text">{{ $message }}</p>
                    @enderror

                </div>

                <div>

                    <label class="label">
                        Catatan Dokter
                    </label>

                    <textarea
                        name="doctor_notes"
                        class="input"
                        placeholder="Catatan tambahan dokter..."
                    >{{ old('doctor_notes') }}</textarea>

                    @error('doctor_notes')
                        <p class="error-text">{{ $message }}</p>
                    @enderror

                </div>

            </div>
                        
            @include('dokter.examinations._inpatient-recommendation')

            {{-- RESEP OBAT --}}
            <div class="card p-6 mb-6">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-2">

                    <div>
                        <div class="section-title">
                            💊 Resep Obat
                        </div>

                        <p class="text-sm text-slate-500 mt-1">
                            Pilih obat dari Master Obat dan isi aturan pemakaiannya.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="addMedicine"
                        class="px-4 py-2 rounded-xl bg-teal-700 text-white font-semibold hover:bg-teal-800"
                    >
                        + Tambah Obat
                    </button>

                </div>


                {{-- DAFTAR RESEP --}}
                <div id="prescriptionContainer" class="space-y-4 mt-5">

                    @php
                        $oldPrescriptions = old('prescriptions', [[]]);
                    @endphp

                    @foreach($oldPrescriptions as $index => $oldPrescription)

                        <div class="prescription-row border border-slate-200 rounded-xl p-4 bg-slate-50">

                            <div class="flex justify-between items-center mb-4">

                                <h3 class="font-semibold text-slate-700">
                                    Obat #{{ $index + 1 }}
                                </h3>

                                <button
                                    type="button"
                                    class="remove-medicine text-red-600 text-sm font-semibold"
                                >
                                    Hapus
                                </button>

                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                {{-- PILIH OBAT --}}
                                <div class="md:col-span-2">

                                    <label class="label">
                                        Nama Obat *
                                    </label>

                                    <select
                                        name="prescriptions[{{ $index }}][medicine_id]"
                                        class="input medicine-select"
                                        required
                                    >

                                        <option value="">
                                            Pilih obat
                                        </option>

                                        @foreach($medicines as $medicine)

                                            <option
                                                value="{{ $medicine->id }}"
                                                data-price="{{ $medicine->selling_price }}"
                                                data-stock="{{ $medicine->stock }}"
                                                data-unit="{{ $medicine->unit }}"
                                                @selected((string) ($oldPrescription['medicine_id'] ?? '') === (string) $medicine->id)
                                            >
                                                {{ $medicine->name }}
                                                | Stok: {{ $medicine->stock }} {{ $medicine->unit }}
                                                | Rp {{ number_format($medicine->selling_price, 0, ',', '.') }}
                                            </option>

                                        @endforeach

                                    </select>

                                    <p class="medicine-info text-xs text-slate-500 mt-2">
                                        Pilih obat untuk melihat harga dan stok.
                                    </p>

                                </div>


                                {{-- JUMLAH --}}
                                <div>

                                    <label class="label">
                                        Jumlah *
                                    </label>

                                    <input
                                        type="number"
                                        name="prescriptions[{{ $index }}][quantity]"
                                        class="input medicine-quantity"
                                        min="1"
                                        value="{{ $oldPrescription['quantity'] ?? 1 }}"
                                        required
                                    >

                                </div>


                                {{-- DOSIS --}}
                                <div>

                                    <label class="label">
                                        Dosis *
                                    </label>

                                    <input
                                        type="text"
                                        name="prescriptions[{{ $index }}][dosage]"
                                        class="input"
                                        value="{{ $oldPrescription['dosage'] ?? '' }}"
                                        placeholder="Contoh: sesuai dosis dokter"
                                        required
                                    >

                                </div>


                                {{-- FREKUENSI --}}
                                <div>

                                    <label class="label">
                                        Frekuensi *
                                    </label>

                                    <input
                                        type="text"
                                        name="prescriptions[{{ $index }}][frequency]"
                                        class="input"
                                        value="{{ $oldPrescription['frequency'] ?? '' }}"
                                        placeholder="Contoh: 3 kali sehari"
                                        required
                                    >

                                </div>


                                {{-- DURASI --}}
                                <div>

                                    <label class="label">
                                        Durasi *
                                    </label>

                                    <input
                                        type="text"
                                        name="prescriptions[{{ $index }}][duration]"
                                        class="input"
                                        value="{{ $oldPrescription['duration'] ?? '' }}"
                                        placeholder="Contoh: 3 hari"
                                        required
                                    >

                                </div>


                                {{-- ATURAN PEMAKAIAN --}}
                                <div class="md:col-span-2">

                                    <label class="label">
                                        Aturan Pemakaian
                                    </label>

                                    <textarea
                                        name="prescriptions[{{ $index }}][instructions]"
                                        class="input"
                                        rows="2"
                                        placeholder="Contoh: Sesudah makan"
                                    >{{ $oldPrescription['instructions'] ?? '' }}</textarea>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- BELUM ADA OBAT --}}
                @if($medicines->isEmpty())

                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl p-4 mt-4">
                        Belum ada obat aktif dengan stok tersedia di Master Obat.
                        Silakan tambahkan obat melalui menu Admin terlebih dahulu.
                    </div>

                @endif


                <p class="text-xs text-slate-500 mt-4">
                    Harga obat diambil dari Master Obat.
                    Stok tidak dipotong saat resep dibuat.
                    Stok akan diperbarui ketika farmasi menyerahkan obat.
                </p>

            </div>


            {{-- TOMBOL SIMPAN --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3 mb-8">

                <a
                    href="{{ route('dokter.patients.index') }}"
                    class="px-6 py-3 rounded-xl border border-slate-300 text-slate-700 font-semibold text-center hover:bg-slate-100"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl bg-teal-700 text-white font-semibold hover:bg-teal-800"
                >
                    Simpan & Kirim ke Farmasi
                </button>

            </div>

        </form>


    </div>

</div>


{{-- JAVASCRIPT RESEP --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('prescriptionContainer');
    const addButton = document.getElementById('addMedicine');

    let nextIndex = {{ count($oldPrescriptions) }};

    const hasMedicines = {{ $medicines->isNotEmpty() ? 'true' : 'false' }};


    // Menampilkan informasi harga dan stok obat.
    function updateMedicineInfo(row) {

        const select = row.querySelector('.medicine-select');
        const info = row.querySelector('.medicine-info');

        const option = select.options[select.selectedIndex];

        if (!option || !option.value) {

            info.textContent =
                'Pilih obat untuk melihat harga dan stok.';

            return;
        }

        const price = Number(option.dataset.price || 0);
        const stock = option.dataset.stock || 0;
        const unit = option.dataset.unit || '';

        info.textContent =
            'Harga: Rp ' +
            price.toLocaleString('id-ID') +
            ' | Stok tersedia: ' +
            stock +
            ' ' +
            unit;
    }


    // Mengubah nomor urut obat.
    function updateRowNumbers() {

        container.querySelectorAll('.prescription-row')
            .forEach(function (row, index) {

                row.querySelector('h3').textContent =
                    'Obat #' + (index + 1);

            });
    }


    // Membuat baris resep baru.
    function createMedicineRow(index) {

        const row = document.createElement('div');

        row.className =
            'prescription-row border border-slate-200 rounded-xl p-4 bg-slate-50';

        row.innerHTML = `
            <div class="flex justify-between items-center mb-4">

                <h3 class="font-semibold text-slate-700">
                    Obat
                </h3>

                <button
                    type="button"
                    class="remove-medicine text-red-600 text-sm font-semibold"
                >
                    Hapus
                </button>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="md:col-span-2">

                    <label class="label">
                        Nama Obat *
                    </label>

                    <select
                        name="prescriptions[${index}][medicine_id]"
                        class="input medicine-select"
                        required
                    >

                        <option value="">
                            Pilih obat
                        </option>

                        @foreach($medicines as $medicine)

                            <option
                                value="{{ $medicine->id }}"
                                data-price="{{ $medicine->selling_price }}"
                                data-stock="{{ $medicine->stock }}"
                                data-unit="{{ $medicine->unit }}"
                            >
                                {{ $medicine->name }}
                                | Stok: {{ $medicine->stock }} {{ $medicine->unit }}
                                | Rp {{ number_format($medicine->selling_price, 0, ',', '.') }}
                            </option>

                        @endforeach

                    </select>

                    <p class="medicine-info text-xs text-slate-500 mt-2">
                        Pilih obat untuk melihat harga dan stok.
                    </p>

                </div>

                <div>

                    <label class="label">
                        Jumlah *
                    </label>

                    <input
                        type="number"
                        name="prescriptions[${index}][quantity]"
                        class="input medicine-quantity"
                        min="1"
                        value="1"
                        required
                    >

                </div>

                <div>

                    <label class="label">
                        Dosis *
                    </label>

                    <input
                        type="text"
                        name="prescriptions[${index}][dosage]"
                        class="input"
                        placeholder="Contoh: sesuai dosis dokter"
                        required
                    >

                </div>

                <div>

                    <label class="label">
                        Frekuensi *
                    </label>

                    <input
                        type="text"
                        name="prescriptions[${index}][frequency]"
                        class="input"
                        placeholder="Contoh: 3 kali sehari"
                        required
                    >

                </div>

                <div>

                    <label class="label">
                        Durasi *
                    </label>

                    <input
                        type="text"
                        name="prescriptions[${index}][duration]"
                        class="input"
                        placeholder="Contoh: 3 hari"
                        required
                    >

                </div>

                <div class="md:col-span-2">

                    <label class="label">
                        Aturan Pemakaian
                    </label>

                    <textarea
                        name="prescriptions[${index}][instructions]"
                        class="input"
                        rows="2"
                        placeholder="Contoh: Sesudah makan"
                    ></textarea>

                </div>

            </div>
        `;

        return row;
    }


    // Tombol tambah obat.
    addButton.addEventListener('click', function () {

        if (!hasMedicines) {
            alert('Belum ada obat aktif di Master Obat.');
            return;
        }

        if (!container.querySelector('.prescription-row')) {
            nextIndex = 0;
        }

        const row = createMedicineRow(nextIndex++);

        container.appendChild(row);

        updateRowNumbers();

    });


    // Tombol hapus obat.
    container.addEventListener('click', function (event) {

        if (event.target.classList.contains('remove-medicine')) {

            const rows =
                container.querySelectorAll('.prescription-row');

            if (rows.length <= 1) {

                alert('Minimal satu baris resep harus tersedia.');

                return;
            }

            event.target
                .closest('.prescription-row')
                .remove();

            updateRowNumbers();

        }

    });


    // Perubahan pilihan obat.
    container.addEventListener('change', function (event) {

        if (event.target.classList.contains('medicine-select')) {

            updateMedicineInfo(
                event.target.closest('.prescription-row')
            );

        }

    });


    // Tampilkan informasi obat pada baris awal.
    container.querySelectorAll('.prescription-row')
        .forEach(function (row) {

            updateMedicineInfo(row);

        });


    // Nonaktifkan tambah obat jika Master Obat kosong.
    if (!hasMedicines) {

        addButton.disabled = true;

        addButton.classList.add(
            'opacity-50',
            'cursor-not-allowed'
        );

    }

});
</script>

</body>
</html>
