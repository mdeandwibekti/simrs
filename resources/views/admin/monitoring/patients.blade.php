<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pasien - Admin SIMRS</title>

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
                Data Pasien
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
        Data Pasien
    </h2>

    <p class="text-gray-500 mt-1 mb-6">
        Seluruh pasien yang terdaftar dalam sistem.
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
                            Nama Pasien
                        </th>

                        <th class="px-6 py-4 text-left">
                            NIK
                        </th>

                        <th class="px-6 py-4 text-left">
                            Jenis Kelamin
                        </th>

                        <th class="px-6 py-4 text-left">
                            No. Telepon
                        </th>

                        <th class="px-6 py-4 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @foreach($patients as $patient)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4">

                                <span class="font-semibold text-gray-900">
                                    {{ $patient->name }}
                                </span>

                            </td>

                            <td class="px-6 py-4">
                                {{ $patient->nik }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $patient->gender }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $patient->phone }}
                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-4 text-center">

                                <a href="{{ route(
                                    'admin.medical-records.show',
                                    $patient->id
                                ) }}"
                                class="inline-flex items-center
                                        gap-2
                                        bg-teal-600
                                        hover:bg-teal-700
                                        text-white
                                        px-4 py-2
                                        rounded-lg
                                        text-sm
                                        font-semibold
                                        transition">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="2">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h7l5 5v11a2 2 0 01-2 2z"/>

                                    </svg>

                                    Lihat Rekam Medis

                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</main>

</body>

</html>