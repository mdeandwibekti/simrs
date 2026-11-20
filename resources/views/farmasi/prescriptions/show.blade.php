<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Resep - SIMRS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f4f7f6;
            color: #333;
        }

        .navbar {
            height: 70px;
            background: #087f6b;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout {
            background: white;
            color: #087f6b;
            border: none;
            padding: 9px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .container {
            padding: 35px;
            max-width: 1200px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #087f6b;
            text-decoration: none;
            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }

        .header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #087f6b;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .card h2 {
            color: #087f6b;
            font-size: 20px;
            margin-bottom: 20px;
        }

        .row {
            margin-bottom: 15px;
        }

        .label {
            color: #777;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .value {
            font-size: 16px;
            font-weight: bold;
        }

        .prescription-box {
            background: #f4f7f6;
            padding: 18px;
            border-radius: 8px;
            white-space: pre-line;
            line-height: 1.7;
            min-height: 100px;
        }

        .diagnosis-box {
            background: #f4f7f6;
            padding: 18px;
            border-radius: 8px;
            line-height: 1.7;
        }

        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .waiting {
            background: #fff3cd;
            color: #856404;
        }

        .processing {
            background: #d1ecf1;
            color: #0c5460;
        }

        .done {
            background: #d4edda;
            color: #155724;
        }

        .actions {
            margin-top: 20px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            padding: 11px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }

        .btn-process {
            background: #087f6b;
            color: white;
        }

        .btn-process:hover {
            background: #066b5a;
        }

        .btn-complete {
            background: #198754;
            color: white;
        }

        .btn-back {
            background: #777;
            color: white;
        }

        .btn-back:hover {
            background: #666;
        }

        textarea {
            width: 100%;
            min-height: 120px;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            resize: vertical;
            margin-top: 8px;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }

        @media (max-width: 800px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 20px;
            }

            .navbar {
                padding: 0 15px;
            }

            .logo {
                font-size: 18px;
            }

            .user span {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="navbar">

    <div class="logo">
        SIMRS | Farmasi
    </div>

    <div class="user">

        <span>
            {{ auth()->user()->name }}
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout">
                Logout
            </button>

        </form>

    </div>

</div>


<div class="container">

    <a href="{{ route('farmasi.dashboard') }}" class="back">
        ← Kembali ke Dashboard Farmasi
    </a>


    {{-- ALERT --}}

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    @if(session('error'))

        <div class="alert alert-error">
            {{ session('error') }}
        </div>

    @endif


    {{-- HEADER --}}

    <div class="header">

        <h1>
            Detail Resep Pasien
        </h1>

        <p>
            Resep dari dokter yang telah menyelesaikan pemeriksaan pasien.
        </p>

    </div>


    {{-- DATA PASIEN & DOKTER --}}

    <div class="grid">

        <div class="card">

            <h2>👤 Data Pasien</h2>

            <div class="row">

                <div class="label">
                    Nama Pasien
                </div>

                <div class="value">
                    {{ $visit->patient->name ?? '-' }}
                </div>

            </div>


            <div class="row">

                <div class="label">
                    NIK
                </div>

                <div class="value">
                    {{ $visit->patient->nik ?? '-' }}
                </div>

            </div>


            <div class="row">

                <div class="label">
                    Nomor Kunjungan
                </div>

                <div class="value">
                    #{{ $visit->id }}
                </div>

            </div>


            <div class="row">

                <div class="label">
                    Tanggal Kunjungan
                </div>

                <div class="value">
                    {{ $visit->visit_date ? \Carbon\Carbon::parse($visit->visit_date)->format('d-m-Y') : '-' }}
                </div>

            </div>

        </div>


        <div class="card">

            <h2>👨‍⚕️ Dokter</h2>

            <div class="row">

                <div class="label">
                    Nama Dokter
                </div>

                <div class="value">
                    Dr. {{ $visit->doctor->name ?? '-' }}
                </div>

            </div>


            <div class="row">

                <div class="label">
                    Poli / Spesialisasi
                </div>

                <div class="value">

                    @if($visit->doctor && $visit->doctor->specialization)

                        {{ ucfirst(str_replace('-', ' ', $visit->doctor->specialization)) }}

                    @else

                        -

                    @endif

                </div>

            </div>


            <div class="row">

                <div class="label">
                    Status
                </div>

                <div class="value">

                    @if($visit->status === 'menunggu farmasi')

                        <span class="status waiting">
                            Menunggu Farmasi
                        </span>

                    @elseif($visit->status === 'obat diproses')

                        <span class="status processing">
                            Obat Diproses
                        </span>

                    @elseif($visit->status === 'selesai')

                        <span class="status done">
                            Selesai
                        </span>

                    @else

                        {{ ucfirst($visit->status) }}

                    @endif

                </div>

            </div>

        </div>

    </div>


    {{-- HASIL DOKTER --}}

    <div class="card">

        <h2>🩺 Hasil Pemeriksaan Dokter</h2>

        @if($visit->examination)

            <div class="row">

                <div class="label">
                    Diagnosis
                </div>

                <div class="diagnosis-box">

                    {{ $visit->examination->diagnosis ?? 'Tidak ada diagnosis' }}

                </div>

            </div>


            <div class="row">

                <div class="label">
                    Tindakan / Pengobatan
                </div>

                <div class="diagnosis-box">

                    {{ $visit->examination->treatment ?? 'Tidak ada tindakan' }}

                </div>

            </div>


            <div class="row">

                <div class="label">
                    Catatan Dokter
                </div>

                <div class="diagnosis-box">

                    {{ $visit->examination->doctor_notes ?? 'Tidak ada catatan' }}

                </div>

            </div>

        @else

            <p>
                Data pemeriksaan dokter belum tersedia.
            </p>

        @endif

    </div>


    {{-- RESEP --}}

    <div class="card" style="margin-top: 20px;">

        <h2>💊 Resep Obat</h2>

        @if($visit->examination && $visit->examination->prescription)

            <div class="prescription-box">

                {{ $visit->examination->prescription }}

            </div>

        @else

            <div class="prescription-box">

                Tidak ada resep obat dari dokter.

            </div>

        @endif


        {{-- AKSI FARMASI --}}

        <div class="actions">

            @if($visit->status === 'menunggu farmasi')

                <form
                    method="POST"
                    action="{{ route('farmasi.prescriptions.process', $visit) }}"
                >

                    @csrf

                    <button type="submit" class="btn btn-process">
                        💊 Mulai Proses Obat
                    </button>

                </form>

            @endif


            @if(in_array($visit->status, ['menunggu farmasi', 'obat diproses']))

                <form
                    method="POST"
                    action="{{ route('farmasi.prescriptions.complete', $visit) }}"
                >

                    @csrf

                    <div style="width: 100%; margin-bottom: 10px;">

                        <label
                            for="pharmacy_notes"
                            style="font-weight: bold;"
                        >
                            Catatan Farmasi
                        </label>

                        <textarea
                            name="pharmacy_notes"
                            id="pharmacy_notes"
                            placeholder="Contoh: Obat telah disiapkan dan diserahkan kepada pasien."
                        ></textarea>

                    </div>

                    <button type="submit" class="btn btn-complete">
                        ✅ Selesaikan Pelayanan
                    </button>

                </form>

            @endif


            @if($visit->status === 'selesai')

                <div class="status done">
                    ✅ Pelayanan farmasi telah selesai.
                </div>

            @endif


            <a
                href="{{ route('farmasi.dashboard') }}"
                class="btn btn-back"
            >
                Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>