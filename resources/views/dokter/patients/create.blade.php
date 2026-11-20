<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Tambah Pasien - SIMRS</title>

    <style>
        * {
            box-sizing: border-box;
        }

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
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
        }

        h2 {
            margin-bottom: 25px;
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
            font-size: 14px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }
    </style>
</head>

<body>

<header class="header">
    <h1>SIMRS - Tambah Pasien</h1>
</header>

<div class="container">

    <div class="card">

        <h2>Data Pasien Baru</h2>

        <form method="POST"
              action="{{ route('dokter.patients.store') }}">

            @csrf

            <div class="form-group">

                <label>NIK</label>

                <input
                    type="text"
                    name="nik"
                    value="{{ old('nik') }}"
                    placeholder="Masukkan NIK pasien"
                    required
                >

                @error('nik')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label>Nama Lengkap</label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nama lengkap pasien"
                    required
                >

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label>Tanggal Lahir</label>

                <input
                    type="date"
                    name="birth_date"
                    value="{{ old('birth_date') }}"
                    required
                >

                @error('birth_date')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label>Jenis Kelamin</label>

                <select name="gender" required>

                    <option value="">-- Pilih Jenis Kelamin --</option>

                    <option value="Laki-laki"
                        {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                        {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>

                </select>

                @error('gender')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>


            <div class="form-group">

                <label>Alamat</label>

                <textarea
                    name="address"
                    placeholder="Alamat lengkap pasien"
                >{{ old('address') }}</textarea>

            </div>


            <div class="form-group">

                <label>Nomor Telepon</label>

                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="08xxxxxxxxxx"
                >

            </div>


            <div class="form-group">

                <label>Golongan Darah</label>

                <select name="blood_type">

                    <option value="">-- Pilih --</option>

                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="AB">AB</option>
                    <option value="O">O</option>

                </select>

            </div>


            <div class="form-group">

                <label>Riwayat Alergi</label>

                <textarea
                    name="allergies"
                    placeholder="Contoh: Alergi obat tertentu / Tidak ada"
                >{{ old('allergies') }}</textarea>

            </div>


            <div class="buttons">

                <a href="{{ route('dokter.patients.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit"
                        class="btn btn-primary">
                    Simpan Pasien
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>