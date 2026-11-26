@extends('dokter.examinations.layout')

@section('title', 'Pemeriksaan Dokter Mata')

@section('heading')
    👁️ Pemeriksaan Dokter Mata
@endsection

@section('description')
    Form pemeriksaan mata, ketajaman penglihatan, dan kondisi mata pasien.
@endsection

@section('specialization')
    SPESIALIS MATA
@endsection

@section('form')

<form method="POST"
      action="{{ route('dokter.examinations.store', $patient) }}">

    @csrf

    <div class="card">

        <h2>👁️ Anamnesis Mata</h2>

        <div class="grid">

            <div class="form-group">
                <label>Tanggal Pemeriksaan</label>

                <input type="date"
                       name="examination_date"
                       value="{{ old('examination_date', date('Y-m-d')) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Mata yang Dikeluhkan</label>

                <select name="affected_eye">
                    <option value="">-- Pilih --</option>

                    <option value="Mata kanan"
                        {{ old('affected_eye') == 'Mata kanan' ? 'selected' : '' }}>
                        Mata kanan
                    </option>

                    <option value="Mata kiri"
                        {{ old('affected_eye') == 'Mata kiri' ? 'selected' : '' }}>
                        Mata kiri
                    </option>

                    <option value="Kedua mata"
                        {{ old('affected_eye') == 'Kedua mata' ? 'selected' : '' }}>
                        Kedua mata
                    </option>
                </select>
            </div>

            <div class="form-group full">
                <label>Keluhan Utama <span class="required">*</span></label>

                <textarea name="chief_complaint"
                          required
                          placeholder="Keluhan mata pasien...">{{ old('chief_complaint') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Riwayat Keluhan Mata</label>

                <textarea name="eye_history">{{ old('eye_history') }}</textarea>
            </div>

        </div>

    </div>

    <div class="card">

        <h2>🔎 Pemeriksaan Mata</h2>

        <div class="grid">

            <div class="form-group">
                <label>Visus Mata Kanan</label>

                <input type="text"
                       name="visual_acuity_right"
                       value="{{ old('visual_acuity_right') }}"
                       placeholder="Contoh: 6/6">
            </div>

            <div class="form-group">
                <label>Visus Mata Kiri</label>

                <input type="text"
                       name="visual_acuity_left"
                       value="{{ old('visual_acuity_left') }}"
                       placeholder="Contoh: 6/6">
            </div>

            <div class="form-group full">
                <label>Tekanan Intraokular</label>

                <input type="text"
                       name="intraocular_pressure"
                       value="{{ old('intraocular_pressure') }}"
                       placeholder="Masukkan hasil pemeriksaan tekanan mata">
            </div>

            <div class="form-group full">
                <label>Pemeriksaan Segmen Anterior</label>

                <textarea name="anterior_segment">{{ old('anterior_segment') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Pemeriksaan Retina</label>

                <textarea name="retina_examination">{{ old('retina_examination') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Hasil Pemeriksaan Mata</label>

                <textarea name="eye_examination_result">{{ old('eye_examination_result') }}</textarea>
            </div>

        </div>

    </div>

    <div class="card">

        <h2>📝 Diagnosis dan Tindakan</h2>

        <div class="grid">

            <div class="form-group full">
                <label>Diagnosis</label>

                <textarea name="diagnosis">{{ old('diagnosis') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Tindakan / Terapi</label>

                <textarea name="treatment">{{ old('treatment') }}</textarea>
            </div>

            <div class="form-group full">
                <label>Catatan Dokter</label>

                <textarea name="doctor_notes">{{ old('doctor_notes') }}</textarea>
            </div>

        </div>

    </div>
    
    @include('dokter.examinations._inpatient-recommendation')

    <div class="actions">

        <a href="{{ route('dokter.patients.show', $patient) }}"
           class="btn btn-back">
            ← Kembali
        </a>

        <button type="submit" class="btn btn-save">
            💾 Simpan Pemeriksaan Mata
        </button>

    </div>

</form>

@endsection