<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Data Pasien - SIMRS</title>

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
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background: #078b78;
            color: white;
            padding: 10px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .back {
            background: #e9eeee;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f1f5f5;
            padding: 13px;
            text-align: left;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #eee;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .action {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 6px;
            text-decoration: none;
            background: #078b78;
            color: white;
            font-size: 13px;
        }

    </style>

</head>


<body>


<div class="header">

    <h1>
        Data Pasien
    </h1>

    <div>
        SIMRS - Perawat
    </div>

</div>


<div class="container">


    <a
        href="{{ route('perawat.dashboard') }}"
        class="btn back"
    >
        ← Dashboard
    </a>


    <br><br>


    @if(session('success'))

        <div class="success">
            {{ session('success') }}
        </div>

    @endif


    <div class="card">


        <div class="top">

            <h2>
                Daftar Pasien
            </h2>

            <a
                href="{{ route('perawat.patients.create') }}"
                class="btn"
            >
                + Tambah Pasien
            </a>

        </div>


        <table>

            <thead>

                <tr>

                    <th>No</th>

                    <th>NIK</th>

                    <th>Nama</th>

                    <th>Tanggal Lahir</th>

                    <th>Jenis Kelamin</th>

                    <th>No. Telepon</th>

                    <th>Aksi</th>

                </tr>

            </thead>


            <tbody>

                @forelse($patients as $patient)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $patient->nik }}
                        </td>

                        <td>
                            <strong>
                                {{ $patient->name }}
                            </strong>
                        </td>

                        <td>
                            {{ $patient->birth_date->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $patient->gender }}
                        </td>

                        <td>
                            {{ $patient->phone ?? '-' }}
                        </td>

                        <td>

                            <a
                                href="{{ route('perawat.patients.show', $patient) }}"
                                class="action"
                            >
                                Detail
                            </a>

                            <a
                                href="{{ route('perawat.patients.edit', $patient) }}"
                                class="action"
                            >
                                Edit
                            </a>

                            <a
                                href="{{ route('perawat.visits.create', $patient) }}"
                                class="action"
                            >
                                🩺 Buat Kunjungan
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="7"
                            style="text-align:center;padding:40px"
                        >

                            Belum ada data pasien.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>


    </div>

</div>


</body>

</html>