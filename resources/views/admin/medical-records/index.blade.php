<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Rekam Medis Pasien - SIMRS</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 min-h-screen">

    {{-- NAVBAR --}}
    <nav class="bg-white border-b border-gray-200">

        <div class="max-w-7xl mx-auto px-6 py-4
                    flex items-center justify-between">

            <div class="flex items-center gap-3">

                <div class="w-11 h-11
                            bg-teal-600
                            rounded-xl
                            flex items-center justify-center
                            text-white text-xl">

                    🏥

                </div>

                <div>

                    <h1 class="font-bold text-xl text-gray-900">
                        SIMRS
                    </h1>

                    <p class="text-xs text-gray-500">
                        Sistem Informasi Manajemen Rumah Sakit
                    </p>

                </div>

            </div>


            <div class="flex items-center gap-4">

                <div class="text-right">

                    <p class="font-semibold text-gray-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-teal-600">
                        Administrator
                    </p>

                </div>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="bg-red-50
                                   text-red-600
                                   px-4 py-2
                                   rounded-xl
                                   font-semibold
                                   hover:bg-red-100">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </nav>


    {{-- CONTENT --}}
    <main class="max-w-7xl mx-auto px-6 py-8">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row
                    md:items-center
                    md:justify-between
                    gap-4 mb-8">

            <div>

                <h2 class="text-3xl font-bold text-gray-900">

                    Rekam Medis Pasien

                </h2>

                <p class="text-gray-500 mt-2">

                    Lihat riwayat pelayanan dan pemeriksaan
                    setiap pasien.

                </p>

            </div>


            <a href="{{ route('admin.monitoring') }}"
               class="inline-flex items-center
                      gap-2
                      bg-white
                      border border-gray-200
                      text-gray-700
                      px-5 py-3
                      rounded-xl
                      font-semibold
                      hover:bg-gray-50">

                ← Monitoring

            </a>

        </div>


        {{-- PATIENT TABLE --}}
        <div class="bg-white
                    rounded-2xl
                    shadow-sm
                    border border-gray-100
                    overflow-hidden">

            <div class="px-6 py-5
                        border-b border-gray-100">

                <h3 class="text-lg font-bold text-gray-900">

                    Daftar Pasien

                </h3>

                <p class="text-sm text-gray-500 mt-1">

                    Pasien yang memiliki riwayat kunjungan.

                </p>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left
                                       px-6 py-4
                                       text-sm
                                       font-semibold
                                       text-gray-600">

                                Pasien

                            </th>

                            <th class="text-left
                                       px-6 py-4
                                       text-sm
                                       font-semibold
                                       text-gray-600">

                                NIK

                            </th>

                            <th class="text-center
                                       px-6 py-4
                                       text-sm
                                       font-semibold
                                       text-gray-600">

                                Kunjungan

                            </th>

                            <th class="text-right
                                       px-6 py-4
                                       text-sm
                                       font-semibold
                                       text-gray-600">

                                Aksi

                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse($patients as $patient)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4">

                                    <div class="font-semibold
                                                text-gray-900">

                                        {{ $patient->name }}

                                    </div>

                                </td>


                                <td class="px-6 py-4
                                           text-gray-600">

                                    {{ $patient->nik }}

                                </td>


                                <td class="px-6 py-4
                                           text-center">

                                    <span class="inline-flex
                                                 items-center
                                                 justify-center
                                                 min-w-10
                                                 px-3 py-1
                                                 bg-teal-50
                                                 text-teal-700
                                                 rounded-full
                                                 font-semibold
                                                 text-sm">

                                        {{ $patient->visits_count }}

                                    </span>

                                </td>


                                <td class="px-6 py-4
                                           text-right">

                                    <a href="{{ route(
                                        'admin.medical-records.show',
                                        $patient
                                    ) }}"
                                       class="inline-flex
                                              items-center
                                              gap-2
                                              bg-teal-600
                                              hover:bg-teal-700
                                              text-white
                                              px-4 py-2
                                              rounded-lg
                                              text-sm
                                              font-semibold">

                                        Lihat Riwayat

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4"
                                    class="px-6 py-12
                                           text-center">

                                    <div class="text-4xl mb-3">
                                        📋
                                    </div>

                                    <p class="font-semibold
                                              text-gray-700">

                                        Belum ada riwayat pasien.

                                    </p>

                                    <p class="text-sm
                                              text-gray-500
                                              mt-1">

                                        Data akan muncul setelah
                                        pasien memiliki kunjungan.

                                    </p>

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