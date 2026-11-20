<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasien Saya - SIMRS</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            line-height: 1.5;
        }

        /* Header Styling */
        .header {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
            color: white;
            padding: 2rem 5%;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            letter-spacing: -0.025em;
        }

        .header p {
            color: #ccfbf1;
            font-size: 0.95rem;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 5%;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .btn.back {
            background-color: white;
            color: #4b5563;
            border: 1px solid #d1d5db;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .btn.back:hover {
            background-color: #f9fafb;
            color: #111827;
        }

        .btn-action {
            background-color: #0d9488;
            color: white;
            padding: 0.4rem 0.875rem;
            border-radius: 0.375rem;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background-color 0.2s;
            display: inline-block;
            text-align: center;
        }

        .btn-action:hover {
            background-color: #0f766e;
        }

        /* Card Styling */
        .card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }

        .card-body {
            padding: 2rem;
        }

        /* Doctor Info Alert */
        .doctor-info {
            background-color: #f0fdfa;
            border: 1px solid #ccfbf1;
            border-left: 4px solid #0d9488;
            padding: 1rem 1.25rem;
            border-radius: 0.5rem;
            margin-bottom: 2rem;
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .doctor-info-item {
            display: flex;
            flex-direction: column;
        }

        .doctor-info-item span {
            font-size: 0.75rem;
            color: #0f766e;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        .doctor-info-item strong {
            color: #111827;
            font-size: 1rem;
            font-weight: 600;
            margin-top: 0.125rem;
        }

        /* Table Title */
        .table-header {
            margin-bottom: 1.5rem;
        }

        .table-header h2 {
            font-size: 1.25rem;
            color: #111827;
            margin-bottom: 0.25rem;
        }

        .table-header p {
            color: #6b7280;
            font-size: 0.875rem;
        }

        /* Table Styling */
        .table-container {
            border-radius: 0.5rem;
            border: 1px solid #e5e7eb;
            /* overflow-x: auto; DIHAPUS agar tidak sliding */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            /* white-space: nowrap; DIHAPUS agar teks panjang bisa turun ke bawah */
        }

        th {
            background-color: #f9fafb;
            text-align: left;
            padding: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #4b5563;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
            color: #374151;
            font-size: 0.875rem;
            vertical-align: middle;
            word-wrap: break-word; /* Memastikan kata panjang dipotong ke bawah */
        }

        tbody tr {
            transition: background-color 0.2s;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .queue-number {
            background-color: #111827;
            color: white;
            padding: 0.25rem 0.6rem;
            border-radius: 0.375rem;
            font-weight: 600;
            font-size: 0.875rem;
        }

        /* Badges / Status */
        .status {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            text-align: center;
        }

        .status.menunggu { background: #fef3c7; color: #92400e; }
        .status.dipanggil { background: #dbeafe; color: #1e40af; }
        .status.diperiksa { background: #e0f2fe; color: #0369a1; }
        .status.selesai { background: #d1fae5; color: #065f46; }
        .status.batal { background: #fee2e2; color: #991b1b; }

        /* Empty State */
        .empty {
            text-align: center;
            padding: 3rem 1rem;
        }

        .empty-icon {
            font-size: 3rem;
            color: #9ca3af;
            margin-bottom: 1rem;
            display: block;
        }

        .empty h3 {
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 1.125rem;
        }

        .empty p {
            color: #6b7280;
            font-size: 0.875rem;
            max-width: 400px;
            margin: 0 auto;
        }
        
        /* Penyesuaian responsif ringan agar tabel tidak meluber ke samping */
        @media (max-width: 768px) {
            th, td {
                padding: 0.75rem 0.5rem;
                font-size: 0.8rem;
            }
            .btn-action {
                padding: 0.3rem 0.5rem;
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Pasien Saya</h1>
    <p>SIMRS - Daftar Pasien Dokter</p>
</div>

<div class="container">
    <a href="{{ url('/dashboard') }}" class="btn back">
        &larr; Kembali
    </a>

    <div class="card">
        <div class="card-body">
            <div class="doctor-info">
                <div class="doctor-info-item">
                    <span>Dokter Pemeriksa</span>
                    <strong>Dr. {{ $doctor->name }}</strong>
                </div>
                <div class="doctor-info-item">
                    <span>Spesialisasi</span>
                    <strong>{{ ucwords(str_replace('-', ' ', $doctor->specialization)) }}</strong>
                </div>
            </div>

            <div class="table-header">
                <h2>Daftar Pasien</h2>
                <p>Berikut adalah pasien yang terdaftar untuk ditangani oleh Anda hari ini.</p>
            </div>

            @if($visits->count() > 0)
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Antrean</th>
                                <th>Nama Pasien</th>
                                <th>NIK</th>
                                <th>Jenis Kelamin</th>
                                <th>Tanggal Kunjungan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($visits as $visit)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="queue-number">{{ $visit->queue_number }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $visit->patient->name }}</strong>
                                    </td>
                                    <td>{{ $visit->patient->nik }}</td>
                                    <td>{{ $visit->patient->gender }}</td>
                                    <td>{{ $visit->visit_date->format('d-m-Y') }}</td>
                                    <td>
                                        <span class="status {{ strtolower($visit->status) }}">
                                            {{ ucfirst($visit->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('dokter.examinations.create', ['patient' => $visit->patient->id]) }}" class="btn-action">
                                            Pemeriksaan
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty">
                    <span class="empty-icon">📁</span>
                    <h3>Belum Ada Pasien</h3>
                    <p>Belum ada pasien yang didaftarkan oleh perawat kepada Anda saat ini.</p>
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>