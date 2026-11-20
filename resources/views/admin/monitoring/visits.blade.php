<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kunjungan - Admin SIMRS</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="bg-gray-100">


<nav class="bg-white border-b shadow-sm">

    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <div>

            <h1 class="text-xl font-bold text-teal-700">
                SIMRS
            </h1>

            <p class="text-xs text-gray-500">
                Monitoring Kunjungan
            </p>

        </div>


        <a
            href="{{ route('admin.monitoring.dashboard') }}"
            class="px-4 py-2 rounded-xl bg-teal-600 text-white text-sm"
        >
            ← Dashboard
        </a>

    </div>

</nav>


<main class="max-w-7xl mx-auto px-6 py-8">

    <h2 class="text-2xl font-bold">
        Data Kunjungan Pasien
    </h2>

    <p class="text-gray-500 mt-1 mb-6">
        Monitoring seluruh perjalanan kunjungan pasien.
    </p>


    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-6 py-4 text-left">
                            No
                        </th>

                        <th class="px-6 py-4 text-left">
                            Pasien
                        </th>

                        <th class="px-6 py-4 text-left">
                            Dokter
                        </th>

                        <th class="px-6 py-4 text-left">
                            Poli
                        </th>

                        <th class="px-6 py-4 text-left">
                            Tanggal
                        </th>

                        <th class="px-6 py-4 text-left">
                            Antrian
                        </th>

                        <th class="px-6 py-4 text-left">
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y">

                    @forelse($visits as $visit)

                        @php

                            $statusClass = match($visit->status) {

                                'menunggu' =>
                                    'bg-gray-100 text-gray-700',

                                'diperiksa perawat' =>
                                    'bg-blue-100 text-blue-700',

                                'menunggu dokter' =>
                                    'bg-purple-100 text-purple-700',

                                'diperiksa dokter' =>
                                    'bg-indigo-100 text-indigo-700',

                                'menunggu farmasi' =>
                                    'bg-orange-100 text-orange-700',

                                'obat diproses' =>
                                    'bg-yellow-100 text-yellow-700',

                                'selesai' =>
                                    'bg-green-100 text-green-700',

                                'batal' =>
                                    'bg-red-100 text-red-700',

                                default =>
                                    'bg-gray-100 text-gray-700',

                            };

                        @endphp


                        <tr class="hover:bg-gray-50">


                            <td class="px-6 py-4">
                                {{ $loop->iteration }}
                            </td>


                            <td class="px-6 py-4 font-semibold">

                                {{ $visit->patient->name ?? '-' }}

                            </td>


                            <td class="px-6 py-4">

                                {{ $visit->doctor->name ?? '-' }}

                            </td>


                            <td class="px-6 py-4">

                                {{ $visit->doctor->specialization ?? '-' }}

                            </td>


                            <td class="px-6 py-4">

                                {{ $visit->visit_date ?? '-' }}

                            </td>


                            <td class="px-6 py-4">

                                {{ $visit->queue_number ?? '-' }}

                            </td>


                            <td class="px-6 py-4">

                                <span
                                    class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}"
                                >
                                    {{ ucfirst($visit->status) }}
                                </span>

                            </td>


                        </tr>


                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="px-6 py-10 text-center text-gray-500"
                            >

                                Belum ada data kunjungan.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</main>

</body>

</html>