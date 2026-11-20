<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Data Perawat - Admin SIMRS</title>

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
                Data Perawat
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
        Data Perawat
    </h2>

    <p class="text-gray-500 mt-1 mb-6">
        Daftar seluruh perawat yang terdaftar dalam sistem.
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
                            Nama
                        </th>

                        <th class="px-6 py-4 text-left">
                            Email
                        </th>

                        <th class="px-6 py-4 text-left">
                            Role
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y">

                    @forelse($nurses as $nurse)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-semibold">
                                {{ $nurse->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $nurse->email }}
                            </td>

                            <td class="px-6 py-4">

                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                    Perawat
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="4"
                                class="px-6 py-10 text-center text-gray-500"
                            >
                                Belum ada perawat.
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