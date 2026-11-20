<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Edit Pasien - SIMRS</title>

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
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
        }

        textarea {
            min-height: 100px;
        }

        .buttons {
            margin-top: 25px;
        }

        button,
        a {
            padding: 11px 18px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background: #2563eb;
            color: white;
        }

        a {
            background: #e5e7eb;
            color: #374151;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>

<body>

<header class="header">
    <h1>SIMRS - Edit Pasien</h1>
</header>

<div class="container">

    <div class="card">

        <h2>Edit Data Pasien</h2>

        <form method="POST"
              action="{{ route('dokter.patients.update', $patient) }}">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>NIK</label>

                <input type="text"
                       name="nik"
                       value="{{ old('nik', $patient->nik) }}"
                       required>

                @error('nik')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $patient->name) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>

                <input type="date"
                       name="birth_date"
                       value="{{ old('birth_date', $patient->birth_date->format('Y-m-d')) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>

                <select name="gender" required>

                    <option value="Laki-laki"
                        {{ $patient->gender == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                        {{ $patient->gender == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>

                </select>
            </div>

            <div class="form-group">
                <label>Alamat</label>

                <textarea name="address">{{ old('address', $patient->address) }}</textarea>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>

                <input type="text"
                       name="phone"
                       value="{{ old('phone', $patient->phone) }}">
            </div>

            <div class="form-group">
                <label>Golongan Darah</label>

                <select name="blood_type">

                    <option value="">-- Pilih --</option>

                    @foreach(['A', 'B', 'AB', 'O'] as $blood)

                        <option value="{{ $blood }}"
                            {{ $patient->blood_type == $blood ? 'selected' : '' }}>
                            {{ $blood }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label>Riwayat Alergi</label>

                <textarea name="allergies">{{ old('allergies', $patient->allergies) }}</textarea>
            </div>

            <div class="buttons">

                <a href="{{ route('dokter.patients.show', $patient) }}">
                    Batal
                </a>

                <button type="submit">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>