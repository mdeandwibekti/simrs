<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kunjungan Pasien - SIMRS</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f7f7;
        }

        .header {
            background: #078b78;
            color: white;
            padding: 25px 40px;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f5f8f8;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .dipanggil {
            background: #cfe2ff;
            color: #084298;
        }

        .diperiksa {
            background: #cff4fc;
            color: #055160;
        }

        .selesai {
            background: #d1e7dd;
            color: #0f5132;
        }

        .batal {
            background: #f8d7da;
            color: #842029;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            background: #078b78;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media(max-width: 800px) {
            table {
                font-size: 13px;
            }

            th,
            td {
                padding: 8px;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h1>Kunjungan Pasien</h1>
    <p>Kelola antrean dan penugasan dokter</p>
</div>

<div class="container">

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">

        <h2>Daftar Kunjungan</h2>

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Antrean</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Spesialisasi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($visits as $visit)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            <strong>
                                {{ $visit->queue_number }}
                            </strong>
                        </td>

                        <td>
                            {{ $visit->patient->name }}
                        </td>

                        <td>
                            Dr. {{ $visit->doctor->name }}
                        </td>

                        <td>
                            {{ ucwords(str_replace('-', ' ', $visit->doctor->specialization)) }}
                        </td>

                        <td>
                            {{ $visit->visit_date->format('d-m-Y') }}
                        </td>

                        <td>
                            <span class="status {{ $visit->status }}">
                                {{ ucfirst($visit->status) }}
                            </span>
                        </td>

                        <td>
                            <a
                                href="{{ route('perawat.visits.show', $visit) }}"
                                class="btn"
                            >
                                Detail
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8">
                            Belum ada kunjungan pasien.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>