<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Detail Rekam Medis - SIMRS</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }

        .header {
            background: #2563eb;
            color: white;
            padding: 20px 40px;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .item {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .item strong {
            display: block;
            margin-bottom: 7px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }
    </style>
</head>

<body>

<header class="header">
    <h1>SIMRS - Detail Rekam Medis</h1>
</header>

<div class="container">

    <div class="card">

        <h2>{{ $medicalRecord->patient->name }}</h2>

        <p>
            Tanggal Pemeriksaan:
            <strong>
                {{ $medicalRecord->examination_date->format('d-m-Y') }}
            </strong>
        </p>

        <p>
            Dokter:
            <strong>
                {{ $medicalRecord->doctor->name }}
            </strong>
        </p>

    </div>


    <div class="card">

        <div class="item">
            <strong>Keluhan Utama</strong>

            {{ $medicalRecord->chief_complaint }}
        </div>


        <div class="item">
            <strong>Riwayat Penyakit</strong>

            {{ $medicalRecord->medical_history ?? '-' }}
        </div>


        <div class="item">
            <strong>Tanda-Tanda Vital</strong>

            Suhu:
            {{ $medicalRecord->temperature ?? '-' }} °C
            <br>

            Tekanan Darah:
            {{ $medicalRecord->blood_pressure ?? '-' }}
            <br>

            Berat:
            {{ $medicalRecord->weight ?? '-' }} kg
            <br>

            Tinggi:
            {{ $medicalRecord->height ?? '-' }} cm
        </div>


        <div class="item">
            <strong>Pemeriksaan Fisik</strong>

            {{ $medicalRecord->physical_examination ?? '-' }}
        </div>


        <div class="item">
            <strong>Diagnosis</strong>

            {{ $medicalRecord->diagnosis }}
        </div>


        <div class="item">
            <strong>Tindakan / Terapi</strong>

            {{ $medicalRecord->treatment ?? '-' }}
        </div>


        <div class="item">
            <strong>Catatan Dokter</strong>

            {{ $medicalRecord->doctor_notes ?? '-' }}
        </div>

    </div>


    <a
        href="{{ route('dokter.patients.show', $medicalRecord->patient) }}"
        class="btn">
        ← Kembali ke Pasien
    </a>

</div>

</body>

</html>