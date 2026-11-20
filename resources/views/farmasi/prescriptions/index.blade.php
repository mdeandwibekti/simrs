<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resep Pasien - SIMRS</title>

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
        }

        .header {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #087f6b;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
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

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #087f6b;
            color: white;
            padding: 14px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        tr:hover {
            background: #f8fbfa;
        }

        .patient-name {
            font-weight: bold;
            color: #333;
        }

        .doctor-name {
            font-weight: bold;
            color: #087f6b;
        }

        .specialization {
            color: #777;
            font-size: 13px;
            margin-top: 4px;
        }

        .diagnosis {
            max-width: 220px;
            color: #555;
        }

        .prescription {
            max-width: 300px;
            color: #555;
            white-space: pre-line;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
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

        .btn {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn-detail {
            background: #087f6b;
            color: white;
        }

        .btn-detail:hover {
            background: #066b5a;
        }

        .empty {
            text-align: center;
            padding: 50px 20px;
            color: #777;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 12px;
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

{{-- NAVBAR --}}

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

    {{-- KEMBALI --}}

    <a
        href="{{ route('farmasi.dashboard') }}"
        class="back"
    >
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
            📋 Resep Pasien
        </h1>

        <p>
            Daftar resep pasien yang dikirim oleh dokter ke bagian farmasi.
        </p>

    </div>


    {{-- TABEL RESEP --}}

    <div class="table-card">

        <div class="table-wrapper">

            @if($prescriptions->count() > 0)

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Pasien</th>

                            <th>Dokter</th>

                            <th>Poli / Spesialisasi</th>

                            <th>Diagnosis</th>

                            <th>Resep Obat</th>

                            <th>Status</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($prescriptions as $index => $visit)

                            <tr>

                                {{-- NO --}}

                                <td>
                                    {{ $index + 1 }}
                                </td>


                                {{-- PASIEN --}}

                                <td>

                                    <div class="patient-name">
                                        {{ $visit->patient->name ?? '-' }}
                                    </div>

                                    @if($visit->patient && $visit->patient->nik)

                                        <div class="specialization">
                                            NIK: {{ $visit->patient->nik }}
                                        </div>

                                    @endif

                                </td>


                                {{-- DOKTER --}}

                                <td>

                                    <div class="doctor-name">
                                        Dr. {{ $visit->doctor->name ?? '-' }}
                                    </div>

                                </td>


                                {{-- SPESIALISASI --}}

                                <td>

                                    @if($visit->doctor && $visit->doctor->specialization)

                                        {{ ucfirst(str_replace('-', ' ', $visit->doctor->specialization)) }}

                                    @else

                                        -

                                    @endif

                                </td>


                                {{-- DIAGNOSIS --}}

                                <td>

                                    <div class="diagnosis">

                                        @if($visit->examination)

                                            {{ $visit->examination->diagnosis ?? '-' }}

                                        @else

                                            -

                                        @endif

                                    </div>

                                </td>


                                {{-- RESEP --}}

                                <td>

                                    <div class="prescription">

                                        @if($visit->examination)

                                            {{ $visit->examination->prescription ?? 'Tidak ada resep' }}

                                        @else

                                            -

                                        @endif

                                    </div>

                                </td>


                                {{-- STATUS --}}

                                <td>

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

                                        <span class="status">
                                            {{ ucfirst($visit->status) }}
                                        </span>

                                    @endif

                                </td>


                                {{-- AKSI --}}

                                <td>

                                    <a
                                        href="{{ route('farmasi.prescriptions.show', $visit) }}"
                                        class="btn btn-detail"
                                    >
                                        Lihat Resep
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="empty">

                    <div class="empty-icon">
                        💊
                    </div>

                    <h3>
                        Belum Ada Resep
                    </h3>

                    <p style="margin-top: 8px;">
                        Belum ada resep pasien yang masuk dari dokter.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

</body>
</html>