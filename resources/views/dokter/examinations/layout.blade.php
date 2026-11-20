<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - SIMRS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .topbar {
            background: #0f766e;
            color: white;
            padding: 18px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
        }

        .doctor-name {
            font-size: 15px;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .header {
            background: white;
            border-radius: 14px;
            padding: 28px 30px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .header h1 {
            margin: 0 0 8px;
            color: #0f766e;
            font-size: 28px;
        }

        .header p {
            margin: 0;
            color: #64748b;
        }

        .badge {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 14px;
            border-radius: 20px;
            background: #ccfbf1;
            color: #115e59;
            font-size: 13px;
            font-weight: bold;
        }

        .card {
            background: white;
            padding: 28px 30px;
            border-radius: 14px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        .card h2 {
            margin: 0 0 22px;
            color: #0f172a;
            font-size: 21px;
        }

        .patient-box {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .patient-item {
            background: #f8fafc;
            border-radius: 10px;
            padding: 15px;
        }

        .patient-item strong {
            display: block;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 5px;
        }

        .patient-item span {
            font-weight: 600;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #334155;
        }

        .required {
            color: #dc2626;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            background: white;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #0f766e;
            box-shadow: 0 0 0 3px rgba(15,118,110,.1);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .section-title {
            grid-column: 1 / -1;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
            margin-top: 5px;
        }

        .section-title h3 {
            margin: 0;
            color: #0f766e;
            font-size: 17px;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .error-box ul {
            margin: 5px 0 0;
            padding-left: 20px;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 40px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        .btn-back {
            background: #e2e8f0;
            color: #334155;
        }

        .btn-save {
            background: #0f766e;
            color: white;
        }

        .btn-save:hover {
            background: #115e59;
        }

        @media(max-width: 800px) {
            .patient-box {
                grid-template-columns: repeat(2, 1fr);
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }
        }

        @media(max-width: 500px) {
            .patient-box {
                grid-template-columns: 1fr;
            }

            .topbar {
                padding: 15px 20px;
            }

            .container {
                padding: 0 12px;
            }

            .card,
            .header {
                padding: 22px 18px;
            }

            .actions {
                flex-direction: column;
                align-items: stretch;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="topbar">
    <div class="brand">
        SIMRS | Pemeriksaan
    </div>

    <div class="doctor-name">
        Dr. {{ auth()->user()->name }}
    </div>
</div>

<div class="container">

    <div class="header">
        <h1>@yield('heading')</h1>
        <p>@yield('description')</p>

        <div class="badge">
            @yield('specialization')
        </div>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <strong>Terjadi kesalahan:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">

        <h2>👤 Data Pasien</h2>

        <div class="patient-box">

            <div class="patient-item">
                <strong>Nama Pasien</strong>
                <span>{{ $patient->name }}</span>
            </div>

            <div class="patient-item">
                <strong>NIK</strong>
                <span>{{ $patient->nik }}</span>
            </div>

            <div class="patient-item">
                <strong>Jenis Kelamin</strong>
                <span>{{ $patient->gender }}</span>
            </div>

            <div class="patient-item">
                <strong>Tanggal Lahir</strong>
                <span>
                    {{ $patient->birth_date?->format('d-m-Y') }}
                </span>
            </div>

        </div>

    </div>

    @yield('form')

</div>

</body>
</html>