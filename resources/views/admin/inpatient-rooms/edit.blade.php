<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar - SIMRS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen">
<main class="max-w-4xl mx-auto px-6 py-10">
    <a href="{{ route('admin.inpatient-rooms.show', $room) }}" class="text-teal-700 font-semibold text-sm">← Kembali ke detail kamar</a>

    <div class="bg-white border rounded-2xl p-6 md:p-8 mt-5">
        <h1 class="text-2xl font-bold text-slate-800">Edit Kamar {{ $room->room_number }}</h1>
        <p class="text-sm text-slate-500 mt-2 mb-7">Perbarui informasi kamar rawat inap.</p>

        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 text-red-700">
                <ul class="list-disc pl-5 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.inpatient-rooms.update', $room) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.inpatient-rooms._form')
        </form>
    </div>
</main>
</body>
</html>
