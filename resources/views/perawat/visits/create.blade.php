<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Kunjungan - SIMRS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f7f7;
            color: #17202a;
        }

        .header {
            background: #078b78;
            color: white;
            padding: 25px 40px;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
        }

        h1, h2 {
            margin-top: 0;
        }

        .patient-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .info {
            background: #f5f8f9;
            padding: 15px;
            border-radius: 10px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd6d9;
            border-radius: 8px;
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }

        .primary {
            background: #078b78;
            color: white;
        }

        .secondary {
            background: #e9eeee;
            color: #333;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .error {
            color: #c0392b;
            font-size: 14px;
            margin-top: 5px;
        }

        @media (max-width: 700px) {
            .patient-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h1>Buat Kunjungan Pasien</h1>
    <p>SIMRS - Pendaftaran Kunjungan</p>
</div>

<div class="container">

    <div class="card">

        <h2>Data Pasien</h2>

        <div class="patient-info">

            <div class="info">
                <strong>Nama</strong><br>
                {{ $patient->name }}
            </div>

            <div class="info">
                <strong>NIK</strong><br>
                {{ $patient->nik }}
            </div>

            <div class="info">
                <strong>Tanggal Lahir</strong><br>
                {{ $patient->birth_date?->format('d-m-Y') }}
            </div>

            <div class="info">
                <strong>Jenis Kelamin</strong><br>
                {{ $patient->gender }}
            </div>

        </div>

    </div>


    <div class="card">

        <h2>Informasi Kunjungan</h2>

        <form
            method="POST"
            action="{{ route('perawat.visits.store', $patient) }}"
        >

            @csrf

            <div class="form-group">

                <label for="visit_date">
                    Tanggal Kunjungan
                </label>

                <input
                    type="date"
                    id="visit_date"
                    name="visit_date"
                    value="{{ old('visit_date', now()->format('Y-m-d')) }}"
                    required
                >

                @error('visit_date')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label for="doctor_id">
                    Dokter Tujuan
                </label>

                <select
                    name="doctor_id"
                    id="doctor_id"
                    required
                >

                    <option value="">
                        -- Pilih Dokter --
                    </option>

                    @foreach($doctors as $doctor)

                        <option
                            value="{{ $doctor->id }}"
                            {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}
                        >
                            Dr. {{ $doctor->name }}
                            -
                            {{ ucwords(str_replace('-', ' ', $doctor->specialization)) }}
                        </option>

                    @endforeach

                </select>

                @error('doctor_id')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label for="queue_number">
                    Nomor Antrean
                </label>

                <input
                    type="text"
                    id="queue_number"
                    name="queue_number"
                    value="{{ old('queue_number') }}"
                    placeholder="Contoh: A-001"
                    required
                >

                @error('queue_number')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label for="notes">
                    Catatan Perawat
                </label>

                <textarea
                    id="notes"
                    name="notes"
                    rows="4"
                    placeholder="Catatan awal pasien..."
                >{{ old('notes') }}</textarea>

                @error('notes')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="actions">

                <a
                    href="{{ route('perawat.patients.show', $patient) }}"
                    class="btn secondary"
                >
                    ← Kembali
                </a>

                <button
                    type="submit"
                    class="btn primary"
                >
                    🏥 Daftarkan ke Dokter
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>