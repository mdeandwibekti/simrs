<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Penerimaan Rawat Inap</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<div class="max-w-7xl mx-auto px-5 py-9">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-bold tracking-widest text-teal-700 mb-2">
                SIMRS | UNIT RAWAT INAP
            </p>
            <h1 class="text-3xl font-bold">Proses Penerimaan Pasien</h1>
            <p class="text-sm text-slate-500 mt-2">
                Pilih pasien yang telah mendapatkan rekomendasi rawat inap dari dokter.
            </p>
        </div>

        <a href="{{ route('administrasi_rawat_inap.dashboard') }}"
           class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-sm font-semibold hover:bg-slate-100">
            Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700 text-sm">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- REKOMENDASI IGD --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-7">
        <div class="p-6 border-b border-slate-100">
            <h2 class="font-bold text-lg">Rekomendasi dari IGD</h2>
            <p class="text-sm text-slate-500 mt-1">
                Pasien IGD yang direkomendasikan dokter untuk rawat inap.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Kunjungan</th>
                        <th class="px-5 py-4">Pasien</th>
                        <th class="px-5 py-4">Dokter</th>
                        <th class="px-5 py-4">Diagnosis</th>
                        <th class="px-5 py-4">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($igdReferrals as $index => $visit)
                        <tr class="hover:bg-teal-50/40">
                            <td class="px-5 py-4">{{ $index + 1 }}</td>
                            <td class="px-5 py-4 font-semibold">
                                {{ $visit->visit_number }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $visit->patient->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $visit->assignedDoctor->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $visit->diagnosis ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('administrasi_rawat_inap.admissions.create', ['sourceType' => 'igd', 'sourceId' => $visit->id]) }}"
                                   class="inline-block rounded-lg bg-teal-700 px-3 py-2 text-xs font-semibold text-white hover:bg-teal-800">
                                    Proses Penerimaan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                Tidak ada rekomendasi rawat inap dari IGD.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- REKOMENDASI RAWAT JALAN --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h2 class="font-bold text-lg">Rekomendasi dari Rawat Jalan</h2>
            <p class="text-sm text-slate-500 mt-1">
                Pasien poli yang direkomendasikan dokter untuk menjalani rawat inap.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Pasien</th>
                        <th class="px-5 py-4">Dokter</th>
                        <th class="px-5 py-4">Diagnosis</th>
                        <th class="px-5 py-4">Alasan</th>
                        <th class="px-5 py-4">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($outpatientReferrals as $index => $examination)
                        <tr class="hover:bg-teal-50/40">
                            <td class="px-5 py-4">{{ $index + 1 }}</td>
                            <td class="px-5 py-4">
                                {{ $examination->examination_date?->format('d-m-Y') ?? '-' }}
                            </td>
                            <td class="px-5 py-4 font-semibold">
                                {{ $examination->patient->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $examination->doctor->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $examination->diagnosis ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $examination->inpatient_recommendation_notes ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('administrasi_rawat_inap.admissions.create', ['sourceType' => 'rawat_jalan', 'sourceId' => $examination->id]) }}"
                                   class="inline-block rounded-lg bg-teal-700 px-3 py-2 text-xs font-semibold text-white hover:bg-teal-800">
                                    Proses Penerimaan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                                Tidak ada rekomendasi rawat inap dari rawat jalan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
