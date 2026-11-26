@php
    $editing = isset($room);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div>
        <label class="block text-sm font-semibold mb-2">Nomor Kamar *</label>
        <input type="text" name="room_number"
               value="{{ old('room_number', $room->room_number ?? '') }}"
               required maxlength="30"
               class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-teal-500">
        @error('room_number') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold mb-2">Nama Kamar</label>
        <input type="text" name="room_name"
               value="{{ old('room_name', $room->room_name ?? '') }}"
               class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-teal-500">
        @error('room_name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold mb-2">Kelas Kamar *</label>
        <select name="room_class" required
                class="w-full border rounded-xl px-4 py-3">
            @foreach(['VIP', 'Kelas 1', 'Kelas 2', 'Kelas 3', 'ICU', 'Isolasi'] as $class)
                <option value="{{ $class }}"
                    @selected(old('room_class', $room->room_class ?? '') === $class)>
                    {{ $class }}
                </option>
            @endforeach
        </select>
        @error('room_class') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold mb-2">Lantai</label>
        <input type="text" name="floor"
               value="{{ old('floor', $room->floor ?? '') }}"
               class="w-full border rounded-xl px-4 py-3">
        @error('floor') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold mb-2">Tarif per Hari (Rp) *</label>
        <input type="number" name="daily_rate" min="0" step="1000" required
               value="{{ old('daily_rate', $room->daily_rate ?? 0) }}"
               class="w-full border rounded-xl px-4 py-3">
        @error('daily_rate') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold mb-2">Status Kamar *</label>
        <select name="status" required class="w-full border rounded-xl px-4 py-3">
            <option value="aktif" @selected(old('status', $room->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $room->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
        </select>
        @error('status') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-semibold mb-2">Catatan</label>
        <textarea name="notes" rows="3"
                  class="w-full border rounded-xl px-4 py-3">{{ old('notes', $room->notes ?? '') }}</textarea>
        @error('notes') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div class="flex flex-wrap gap-3 mt-7">
    <button type="submit"
            class="px-6 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold">
        {{ $editing ? 'Simpan Perubahan' : 'Simpan Kamar' }}
    </button>
    <a href="{{ $editing ? route('admin.inpatient-rooms.show', $room) : route('admin.inpatient-rooms.index') }}"
       class="px-6 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 font-semibold">
        Batal
    </a>
</div>
