<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal Dokter | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">

<div class="max-w-3xl mx-auto px-5 py-8">

    <a href="{{ route('admin.monitoring.doctor-schedules.index') }}"
       class="text-sm text-teal-700 font-semibold hover:underline">
        ← Kembali ke daftar jadwal
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-7 mt-5">
        <h1 class="text-2xl font-bold text-slate-800">Edit Jadwal Dokter</h1>
        <p class="text-sm text-slate-500 mt-1 mb-7">
            Perbarui informasi jadwal praktik dokter.
        </p>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ route('admin.monitoring.doctor-schedules.update', $doctorSchedule) }}">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Pilih Dokter
                </label>
                <select name="doctor_id" required
                        class="w-full border border-slate-300 rounded-xl px-4 py-3">
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}"
                            {{ old('doctor_id', $doctorSchedule->doctor_id) == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }} - {{ $doctor->specialization }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Tanggal Praktik
                </label>
                <input type="date" name="schedule_date"
                       value="{{ old('schedule_date', $doctorSchedule->schedule_date->format('Y-m-d')) }}"
                       required
                       class="w-full border border-slate-300 rounded-xl px-4 py-3">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Jam Mulai
                    </label>
                    <input type="time" name="start_time"
                           value="{{ old('start_time', substr($doctorSchedule->start_time, 0, 5)) }}"
                           required
                           class="w-full border border-slate-300 rounded-xl px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Jam Selesai
                    </label>
                    <input type="time" name="end_time"
                           value="{{ old('end_time', substr($doctorSchedule->end_time, 0, 5)) }}"
                           required
                           class="w-full border border-slate-300 rounded-xl px-4 py-3">
                </div>
            </div>

            <div class="mb-7">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Keterangan (Opsional)
                </label>
                <textarea name="notes" rows="3"
                          class="w-full border border-slate-300 rounded-xl px-4 py-3">{{ old('notes', $doctorSchedule->notes) }}</textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.monitoring.doctor-schedules.index') }}"
                   class="px-5 py-3 rounded-xl border border-slate-300 text-slate-600 font-semibold text-sm">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-3 rounded-xl bg-teal-700 hover:bg-teal-800 text-white font-semibold text-sm">
                    Perbarui Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
