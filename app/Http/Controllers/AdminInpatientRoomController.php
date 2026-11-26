<?php

namespace App\Http\Controllers;

use App\Models\InpatientRoom;
use App\Models\InpatientBed;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminInpatientRoomController extends Controller
{
    public function index()
    {
        $rooms = InpatientRoom::withCount([
            'beds',
            'availableBeds',
        ])->orderBy('room_number')->paginate(12);

        $totalRooms = InpatientRoom::count();
        $activeRooms = InpatientRoom::where('status', 'aktif')->count();
        $totalBeds = InpatientBed::count();
        $availableBeds = InpatientBed::where('status', 'tersedia')->count();
        $occupiedBeds = InpatientBed::where('status', 'terisi')->count();

        return view('admin.inpatient-rooms.index', compact(
            'rooms',
            'totalRooms',
            'activeRooms',
            'totalBeds',
            'availableBeds',
            'occupiedBeds'
        ));
    }

    public function create()
    {
        return view('admin.inpatient-rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => ['required', 'string', 'max:30', 'unique:inpatient_rooms,room_number'],
            'room_name' => ['nullable', 'string', 'max:255'],
            'room_class' => ['required', 'string', 'max:50'],
            'floor' => ['nullable', 'string', 'max:30'],
            'daily_rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'notes' => ['nullable', 'string'],
        ]);

        $room = InpatientRoom::create($validated);

        return redirect()
            ->route('admin.inpatient-rooms.show', $room)
            ->with('success', 'Kamar rawat inap berhasil ditambahkan.');
    }

    public function show(InpatientRoom $inpatientRoom)
    {
        $inpatientRoom->load([
            'beds' => fn ($query) => $query->orderBy('bed_number'),
        ]);

        return view('admin.inpatient-rooms.show', [
            'room' => $inpatientRoom,
        ]);
    }

    public function edit(InpatientRoom $inpatientRoom)
    {
        return view('admin.inpatient-rooms.edit', [
            'room' => $inpatientRoom,
        ]);
    }

    public function update(Request $request, InpatientRoom $inpatientRoom)
    {
        $validated = $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('inpatient_rooms', 'room_number')->ignore($inpatientRoom->id),
            ],
            'room_name' => ['nullable', 'string', 'max:255'],
            'room_class' => ['required', 'string', 'max:50'],
            'floor' => ['nullable', 'string', 'max:30'],
            'daily_rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'notes' => ['nullable', 'string'],
        ]);

        if (
            $validated['status'] === 'nonaktif' &&
            $inpatientRoom->beds()->where('status', 'terisi')->exists()
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'status' => 'Kamar tidak dapat dinonaktifkan karena masih memiliki tempat tidur terisi.',
                ]);
        }

        $inpatientRoom->update($validated);

        return redirect()
            ->route('admin.inpatient-rooms.show', $inpatientRoom)
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function storeBed(Request $request, InpatientRoom $inpatientRoom)
    {
        if ($inpatientRoom->status !== 'aktif') {
            return back()->with('error', 'Tempat tidur tidak dapat ditambahkan ke kamar nonaktif.');
        }

        $validated = $request->validate([
            'bed_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('inpatient_beds', 'bed_number')
                    ->where('room_id', $inpatientRoom->id),
            ],
            'notes' => ['nullable', 'string'],
        ]);

        $inpatientRoom->beds()->create([
            'bed_number' => $validated['bed_number'],
            'status' => 'tersedia',
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Tempat tidur berhasil ditambahkan.');
    }

    public function updateBed(Request $request, InpatientRoom $inpatientRoom, InpatientBed $bed)
    {
        abort_unless($bed->room_id === $inpatientRoom->id, 404);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['tersedia', 'perawatan'])],
        ]);

        if ($bed->status === 'terisi') {
            return back()->with('error', 'Status tempat tidur terisi hanya dapat diubah melalui proses rawat inap.');
        }

        $bed->update($validated);

        return back()->with('success', 'Status tempat tidur berhasil diperbarui.');
    }

    public function destroyBed(InpatientRoom $inpatientRoom, InpatientBed $bed)
    {
        abort_unless($bed->room_id === $inpatientRoom->id, 404);

        if ($bed->status === 'terisi') {
            return back()->with('error', 'Tempat tidur yang sedang terisi tidak dapat dihapus.');
        }

        $bed->delete();

        return back()->with('success', 'Tempat tidur berhasil dihapus.');
    }

    public function destroy(InpatientRoom $inpatientRoom)
    {
        if ($inpatientRoom->beds()->exists()) {
            return back()->with(
                'error',
                'Kamar tidak dapat dihapus karena masih memiliki data tempat tidur. Hapus tempat tidur terlebih dahulu.'
            );
        }

        $inpatientRoom->delete();

        return redirect()
            ->route('admin.inpatient-rooms.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }
}
