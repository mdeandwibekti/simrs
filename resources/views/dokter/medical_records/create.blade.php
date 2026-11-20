<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pemeriksaan Pasien - SIMRS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }

        .header {
            background: #2563eb;
            color: white;
            padding: 20px 40px;
        }

        .header h1 {
            margin: 0;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        .patient-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .info-item {
            padding: 12px;
            background: #f8fafc;
            border-radius: 7px;
        }

        .info-item strong {
            display: block;
            margin-bottom: 5px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .vitals {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        @media(max-width: 700px) {
            .patient-info,
            .vitals {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h1>SIMRS - Pemeriksaan Pasien</h1>
</header>

<div class="container">

    {{-- DATA PASIEN --}}
    <div class="card">

        <h2>Data Pasien</h2>

        <div class="patient-info">

            <div class="info-item">
                <strong>Nama</strong>
                {{ $patient->name }}
            </div>

            <div class="info-item">
                <strong>NIK</strong>
                {{ $patient->nik }}
            </div>

            <div class="info-item">
                <strong>Tanggal Lahir</strong>
                {{ $patient->birth_date->format('d-m-Y') }}
            </div>

            <div class="info-item">
                <strong>Jenis Kelamin</strong>
                {{ $patient->gender }}
            </div>

            <div class="info-item">
                <strong>Golongan Darah</strong>
                {{ $patient->blood_type ?? '-' }}
            </div>

            <div class="info-item">
                <strong>Alergi</strong>
                {{ $patient->allergies ?? 'Tidak ada informasi' }}
            </div>

        </div>

    </div>


    {{-- FORM PEMERIKSAAN --}}
    <div class="card">

        <h2>Form Pemeriksaan</h2>

        <form method="POST"
              action="{{ route('dokter.medical-records.store', $patient) }}">

            @csrf

            <div class="form-group">

                <label>Tanggal Pemeriksaan</label>

                <input
                    type="date"
                    name="examination_date"
                    value="{{ old('examination_date', date('Y-m-d')) }}"
                    required
                >

                @error('examination_date')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label>Keluhan Utama *</label>

                <textarea
                    name="chief_complaint"
                    placeholder="Tuliskan keluhan utama yang disampaikan pasien..."
                    required
                >{{ old('chief_complaint') }}</textarea>

                @error('chief_complaint')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label>Riwayat Penyakit</label>

                <textarea
                    name="medical_history"
                    placeholder="Riwayat penyakit pasien..."
                >{{ old('medical_history') }}</textarea>

            </div>


            <h3>Tanda-Tanda Vital</h3>

            <div class="vitals">

                <div class="form-group">
                    <label>Suhu (°C)</label>

                    <input
                        type="number"
                        step="0.1"
                        name="temperature"
                        value="{{ old('temperature') }}"
                        placeholder="36.5"
                    >
                </div>


                <div class="form-group">
                    <label>Tekanan Darah</label>

                    <input
                        type="text"
                        name="blood_pressure"
                        value="{{ old('blood_pressure') }}"
                        placeholder="120/80"
                    >
                </div>


                <div class="form-group">
                    <label>Berat Badan (kg)</label>

                    <input
                        type="number"
                        step="0.01"
                        name="weight"
                        value="{{ old('weight') }}"
                        placeholder="60"
                    >
                </div>


                <div class="form-group">
                    <label>Tinggi Badan (cm)</label>

                    <input
                        type="number"
                        step="0.01"
                        name="height"
                        value="{{ old('height') }}"
                        placeholder="170"
                    >
                </div>

            </div>


            <div class="form-group">

                <label>Pemeriksaan Fisik</label>

                <textarea
                    name="physical_examination"
                    placeholder="Hasil pemeriksaan fisik pasien..."
                >{{ old('physical_examination') }}</textarea>

            </div>


            <div class="form-group">

                <label>Diagnosis *</label>

                <textarea
                    name="diagnosis"
                    placeholder="Tuliskan diagnosis pasien..."
                    required
                >{{ old('diagnosis') }}</textarea>

                @error('diagnosis')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label>Tindakan / Terapi</label>

                <textarea
                    name="treatment"
                    placeholder="Tindakan atau terapi yang diberikan..."
                >{{ old('treatment') }}</textarea>

            </div>


            <div class="form-group">

                <label>Catatan Dokter</label>

                <textarea
                    name="doctor_notes"
                    placeholder="Catatan tambahan dokter..."
                >{{ old('doctor_notes') }}</textarea>

            </div>


            <div class="buttons">

                <a
                    href="{{ route('dokter.patients.show', $patient) }}"
                    class="btn btn-secondary">
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-primary">
                    Simpan Pemeriksaan
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>