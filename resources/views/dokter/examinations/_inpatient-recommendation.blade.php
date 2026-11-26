<div style="background:#f0fdfa; border:1px solid #99f6e4; border-radius:14px; padding:22px; margin-bottom:24px;">

    <h2 style="font-size:18px; font-weight:700; color:#115e59; margin-bottom:8px;">
        Rekomendasi Rawat Inap
    </h2>

    <p style="font-size:13px; color:#475569; margin-bottom:18px;">
        Tentukan apakah berdasarkan hasil pemeriksaan pasien perlu menjalani rawat inap.
    </p>

    <div style="margin-bottom:16px;">

        <label for="recommend_inpatient"
               style="display:block; font-weight:600; margin-bottom:8px; color:#334155;">
            Rekomendasi dokter
        </label>

        <select
            name="recommend_inpatient"
            id="recommend_inpatient"
            required
            style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px; background:white;"
        >
            <option value="0" {{ old('recommend_inpatient', '0') == '0' ? 'selected' : '' }}>
                Tidak merekomendasikan rawat inap
            </option>

            <option value="1" {{ old('recommend_inpatient') == '1' ? 'selected' : '' }}>
                Ya, merekomendasikan rawat inap
            </option>
        </select>

        @error('recommend_inpatient')
            <p style="color:#dc2626; font-size:13px; margin-top:5px;">
                {{ $message }}
            </p>
        @enderror

    </div>

    <div>

        <label for="inpatient_recommendation_notes"
               style="display:block; font-weight:600; margin-bottom:8px; color:#334155;">
            Alasan / Indikasi Rawat Inap
        </label>

        <textarea
            name="inpatient_recommendation_notes"
            id="inpatient_recommendation_notes"
            rows="4"
            placeholder="Jelaskan alasan medis pasien perlu menjalani rawat inap..."
            style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px; background:white;"
        >{{ old('inpatient_recommendation_notes') }}</textarea>

        @error('inpatient_recommendation_notes')
            <p style="color:#dc2626; font-size:13px; margin-top:5px;">
                {{ $message }}
            </p>
        @enderror

    </div>

    <p style="font-size:12px; color:#64748b; margin-top:12px;">
        Alasan wajib diisi apabila dokter memilih rekomendasi rawat inap.
    </p>

</div>
