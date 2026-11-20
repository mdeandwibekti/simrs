<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Tambah Pasien - SIMRS</title>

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
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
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
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            min-height: 100px;
        }

        .btn {
            background: #078b78;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #078b78;
            text-decoration: none;
        }

        .error {
            color: #b02a37;
            font-size: 13px;
            margin-top: 5px;
        }

    </style>

</head>


<body>


<div class="header">

    <h1>
        Tambah Pasien
    </h1>

    <div>
        SIMRS - Perawat
    </div>

</div>


<div class="container">


    <a
        href="{{ route('perawat.patients.index') }}"
        class="back"
    >
        ← Kembali ke Data Pasien
    </a>


    <div class="card">

        <h2>
            Form Data Pasien
        </h2>


        <form
            method="POST"
            action="{{ route('perawat.patients.store') }}"
        >

            @csrf


            <div class="form-group">

                <label>
                    NIK *
                </label>

                <input
                    type="text"
                    name="nik"
                    value="{{ old('nik') }}"
                    required
                >

                @error('nik')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>



            <div class="form-group">

                <label>
                    Nama Lengkap *
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                >

                @error('name')
                    <div class="error">
                        {{ $message }}
                    </div>
                @enderror

            </div>



            <div class="form-group">

                <label>
                    Tanggal Lahir *
                </label>

                <input
                    type="date"
                    name="birth_date"
                    value="{{ old('birth_date') }}"
                    required
                >

            </div>



            <div class="form-group">

                <label>
                    Jenis Kelamin *
                </label>

                <select
                    name="gender"
                    required
                >

                    <option value="">
                        -- Pilih Jenis Kelamin --
                    </option>

                    <option
                        value="Laki-laki"
                        {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}
                    >
                        Laki-laki
                    </option>

                    <option
                        value="Perempuan"
                        {{ old('gender') == 'Perempuan' ? 'selected' : '' }}
                    >
                        Perempuan
                    </option>

                </select>

            </div>



            <div class="form-group">

                <label>
                    Alamat
                </label>

                <textarea name="address">{{ old('address') }}</textarea>

            </div>



            <div class="form-group">

                <label>
                    Nomor Telepon
                </label>

                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                >

            </div>



            <div class="form-group">

                <label>
                    Golongan Darah
                </label>

                <select name="blood_type">

                    <option value="">
                        -- Pilih --
                    </option>

                    <option value="A">A</option>

                    <option value="B">B</option>

                    <option value="AB">AB</option>

                    <option value="O">O</option>

                </select>

            </div>



            <div class="form-group">

                <label>
                    Alergi
                </label>

                <textarea
                    name="allergies"
                    placeholder="Tuliskan alergi pasien jika ada"
                >{{ old('allergies') }}</textarea>

            </div>



            <button
                type="submit"
                class="btn"
            >
                Simpan Data Pasien
            </button>


        </form>

    </div>

</div>


</body>

</html>