<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Rekam Medis - SIMRS</title>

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
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .record {
            border-left: 4px solid #2563eb;
            padding: 18px;
            margin-bottom: 15px;
            background: #f8fafc;
        }

        .record h3 {
            margin-top: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 7px;
            text-decoration: none;
            background: #2563eb;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }
    </style>
</head>

<body>

<header class="header">
    <h1>SIMRS - Rekam Medis</h1>
</header>

<div class="container">

    <div class="card">

        <h2>{{ $patient->name }}</h2>

        <p>
            NIK: {{ $patient->nik }}
        </p>

        <a
            href="{{ route('dokter.medical-records.create', $patient) }}"
            class="btn">
            + Pemeriksaan Baru
        </a>

    </div>


    <div class="card">

        <h2>Riwayat Pemeriksaan</h2>

        @if($medicalRecords->count() > 0)

            @foreach($medicalRecords as $record)

                <div class="record">

                    <h3>
                        Pemeriksaan
                        {{ $record->examination_date->format('d-m-Y') }}
                    </h3>

                    <p>
                        <strong>Dokter:</strong>
                        {{ $record->doctor->name }}
                    </p>

                    <p>
                        <strong>Keluhan:</strong>
                        {{ $record->chief_complaint }}
                    </p>

                    <p>
                        <strong>Diagnosis:</strong>
                        {{ $record->diagnosis }}
                    </p>

                    <a
                        href="{{ route('dokter.medical-records.show', $record) }}"
                        class="btn">
                        Lihat Detail
                    </a>

                </div>

            @endforeach

        @else

            <div class="empty">
                Belum ada riwayat pemeriksaan pasien.
            </div>

        @endif

    </div>

</div>

</body>

</html>