<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Farmasi - SIMRS</title>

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

        .logout:hover {
            background: #e8f5f2;
        }

        .container {
            padding: 35px;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            color: #087f6b;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #777;
        }

        /* STATISTIK */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .card h3 {
            color: #087f6b;
            margin-bottom: 10px;
        }

        .card .number {
            font-size: 30px;
            font-weight: bold;
            color: #333;
        }

        .card p {
            color: #777;
            margin-top: 5px;
        }

        /* RESEP */

        .prescription-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h2 {
            color: #087f6b;
            font-size: 22px;
        }

        .section-header p {
            color: #777;
            font-size: 14px;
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
            color: #555;
            max-width: 220px;
        }

        .prescription {
            max-width: 300px;
            white-space: pre-line;
            color: #555;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-waiting {
            background: #fff3cd;
            color: #856404;
        }

        .status-processing {
            background: #d1ecf1;
            color: #0c5460;
        }

        /* BUTTON */

        .btn-detail {
            display: inline-block;
            background: #087f6b;
            color: white;
            text-decoration: none;
            padding: 8px 13px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-detail:hover {
            background: #066b5a;
        }

        /* KOSONG */

        .empty {
            text-align: center;
            padding: 45px 20px;
            color: #777;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 10px;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 20px;
            }
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 0 15px;
            }

            .logo {
                font-size: 18px;
            }

            .user span {
                display: none;
            }

            .container {
                padding: 15px;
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

    {{-- WELCOME --}}

    <div class="welcome">

        <h1>
            Selamat Datang, {{ auth()->user()->name }}
        </h1>

        <p>
            Berikut adalah daftar resep pasien yang masuk dari dokter.
        </p>

    </div>


    {{-- STATISTIK --}}

    <div class="cards">

        <div class="card">

            <h3>💊 Menunggu Farmasi</h3>

            <div class="number">
                {{ $waitingCount ?? 0 }}
            </div>

            <p>
                Resep menunggu diproses
            </p>

        </div>


        <div class="card">

            <h3>📦 Obat Diproses</h3>

            <div class="number">
                {{ $processingCount ?? 0 }}
            </div>

            <p>
                Resep sedang diproses
            </p>

        </div>


        <div class="card">

            <h3>✅ Selesai Hari Ini</h3>

            <div class="number">
                {{ $completedTodayCount ?? 0 }}
            </div>

            <p>
                Pelayanan farmasi selesai
            </p>

        </div>

    </div>


    {{-- DAFTAR RESEP DARI DOKTER --}}

    <div class="prescription-section">

        <div class="section-header">

            <div>
                <h2>📋 Resep Pasien dari Dokter</h2>

                <p>
                    Daftar pasien yang telah diperiksa dokter dan membutuhkan pelayanan farmasi.
                </p>
            </div>

        </div>


        <div class="table-wrapper">

            @if(isset($activePrescriptions) && $activePrescriptions->count() > 0)

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Pasien</th>

                            <th>Dokter / Poli</th>

                            <th>Diagnosis</th>

                            <th>Resep Obat</th>

                            <th>Status</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($activePrescriptions as $index => $visit)

                            <tr>

                                {{-- NOMOR --}}

                                <td>
                                    {{ $index + 1 }}
                                </td>


                                {{-- PASIEN --}}

                                <td>

                                    <div class="patient-name">
                                        {{ $visit->patient->name ?? '-' }}
                                    </div>

                                    @if(isset($visit->patient->nik))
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

                                    @if(isset($visit->doctor->specialization))
                                        <div class="specialization">
                                            Poli:
                                            {{ ucfirst(str_replace('-', ' ', $visit->doctor->specialization)) }}
                                        </div>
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

                                        <span class="status status-waiting">
                                            Menunggu Farmasi
                                        </span>

                                    @elseif($visit->status === 'obat diproses')

                                        <span class="status status-processing">
                                            Obat Diproses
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
                                        class="btn-detail"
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

                    <p>
                        Belum ada pasien yang dikirim dokter ke bagian farmasi.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

</body>
</html>