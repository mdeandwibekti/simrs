<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Kepulangan | SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">

<div class="max-w-7xl mx-auto px-5 py-8">

    <div class="mb-7">
        <p class="text-xs font-bold tracking-widest text-teal-700 mb-2">
            SIMRS | ADMINISTRASI RAWAT INAP
        </p>

        <h1 class="text-3xl font-bold">Konfirmasi Kepulangan Pasien</h1>

        <p class="mt-2 text-sm text-slate-500">
            Periksa pengajuan dokter sebelum menyelesaikan proses rawat inap.
        </p>
    </div>

    <a href="{{ route('administrasi_rawat_inap.dashboard') }}"
       class="inline-block mb-5 text-sm font-semibold text-teal-700 hover:underline">
        ← Kembali ke Dashboard
    </a>

    @if(session('success'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Menunggu Konfirmasi</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">
                {{ $admissions->total() }}
            </p>
            <p class="mt-1 text-xs text-slate-400">Pengajuan kepulangan pasien</p>
        </div>
    </div>

    @forelse($admissions as $admission)

        <section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50 p-5">
                <div>
                    <p class="text-xs font-bold tracking-wider text-teal-700">
                        NOMOR RAWAT INAP
                    </p>

                    <h2 class="mt-1 text-lg font-bold">
                        {{ $admission->admission_number }}
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Diajukan:
                        {{ $admission->discharge_requested_at?->format('d-m-Y H:i') ?? '-' }}
                    </p>
                </div>

                <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-700">
                    Menunggu Konfirmasi
                </span>
            </div>

            <div class="p-5">

                <h3 class="mb-4 font-bold text-slate-800">
                    Informasi Pasien
                </h3>

                <div class="grid grid-cols-1 gap-5 text-sm md:grid-cols-2 lg:grid-cols-3">

                    <div>
                        <p class="mb-1 text-slate-500">Nama Pasien</p>
                        <p class="font-semibold">
                            {{ $admission->patient->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="mb-1 text-slate-500">Dokter Penanggung Jawab</p>
                        <p class="font-semibold">
                            {{ $admission->attendingDoctor->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="mb-1 text-slate-500">Dokter Pengaju</p>
                        <p class="font-semibold">
                            {{ $admission->dischargeRequestedBy->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="mb-1 text-slate-500">Kamar</p>
                        <p class="font-semibold">
                            {{ $admission->room->room_number ?? '-' }}
                            - {{ $admission->room->room_name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="mb-1 text-slate-500">Tempat Tidur</p>
                        <p class="font-semibold">
                            {{ $admission->bed->bed_number ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="mb-1 text-slate-500">Tanggal Masuk</p>
                        <p class="font-semibold">
                            {{ $admission->admitted_at?->format('d-m-Y H:i') ?? '-' }}
                        </p>
                    </div>

                </div>

                <div class="mt-6 border-t border-slate-100 pt-5">
                    <h3 class="mb-4 font-bold">Ringkasan Pengajuan Dokter</h3>

                    <div class="space-y-4 text-sm">

                        <div>
                            <p class="mb-1 text-slate-500">Diagnosis Akhir</p>
                            <p class="whitespace-pre-line font-medium">{{ $admission->final_diagnosis ?: '-' }}</p>
                        </div>

                        <div>
                            <p class="mb-1 text-slate-500">Kondisi Pasien</p>
                            <p class="font-semibold">
                                @switch($admission->discharge_condition)
                                    @case('membaik') Membaik @break
                                    @case('sembuh') Sembuh @break
                                    @case('dirujuk') Dirujuk @break
                                    @case('meninggal') Meninggal @break
                                    @default -
                                @endswitch
                            </p>
                        </div>

                        <div>
                            <p class="mb-1 text-slate-500">Ringkasan Medis</p>
                            <div class="rounded-xl bg-slate-50 p-4 whitespace-pre-line leading-relaxed">{{ $admission->discharge_summary ?: '-' }}</div>
                        </div>

                        <div>
                            <p class="mb-1 text-slate-500">Instruksi Setelah Pulang</p>
                            <div class="rounded-xl bg-slate-50 p-4 whitespace-pre-line leading-relaxed">{{ $admission->discharge_instructions ?: 'Tidak ada instruksi tambahan.' }}</div>
                        </div>

                    </div>
                </div>

                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    <p class="font-bold mb-1">Perhatian</p>
                    Pastikan data pengajuan telah diperiksa. Setelah dikonfirmasi,
                    status rawat inap menjadi selesai dan tempat tidur pasien
                    akan tersedia kembali.
                </div>

                <form method="POST"
                      action="{{ route('administrasi_rawat_inap.discharges.confirm', $admission->id) }}"
                      class="mt-6 flex justify-end"
                      onsubmit="return confirm('Apakah Anda yakin sudah memeriksa pengajuan ini dan ingin mengonfirmasi kepulangan pasien?')">

                    @csrf

                    <button type="submit"
                            class="rounded-xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">
                        Konfirmasi Pasien Pulang
                    </button>
                </form>

            </div>
        </section>

    @empty

        <div class="rounded-2xl border border-slate-200 bg-white px-5 py-16 text-center shadow-sm">
            <div class="mb-3 text-4xl text-teal-600">✓</div>
            <h3 class="text-lg font-bold text-slate-800">
                Tidak Ada Pengajuan Kepulangan
            </h3>
            <p class="mt-2 text-sm text-slate-500">
                Belum ada pasien yang menunggu konfirmasi kepulangan.
            </p>
        </div>

    @endforelse

    <div class="mt-6">
        {{ $admissions->links() }}
    </div>

    <footer class="mt-10 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} SIMRS. Sistem Informasi Manajemen Rumah Sakit.
    </footer>

</div>

</body>
</html>
