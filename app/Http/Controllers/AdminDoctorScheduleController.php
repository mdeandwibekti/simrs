<?php

namespace App\Http\Controllers;

use App\Models\DoctorSchedule;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDoctorScheduleController extends Controller
{
    public function index()
    {
        $schedules = DoctorSchedule::with('doctor')
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->paginate(15);

        return view('admin.monitoring.doctor-schedules.index', compact('schedules'));
    }

    public function create()
    {
        $doctors = User::where('role', 'dokter')
            ->whereNotNull('specialization')
            ->orderBy('name')
            ->get();

        return view('admin.monitoring.doctor-schedules.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'schedule_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $doctor = User::where('id', $validated['doctor_id'])
            ->where('role', 'dokter')
            ->whereNotNull('specialization')
            ->exists();

        if (!$doctor) {
            return back()->withErrors([
                'doctor_id' => 'Dokter yang dipilih tidak valid.',
            ])->withInput();
        }

        if ($validated['end_time'] <= $validated['start_time']) {
            return back()->withErrors([
                'end_time' => 'Jam selesai harus lebih besar dari jam mulai.',
            ])->withInput();
        }

        if ($this->hasConflict($validated)) {
            return back()->withErrors([
                'start_time' => 'Jadwal dokter bertabrakan dengan jadwal lain pada tanggal tersebut.',
            ])->withInput();
        }

        DoctorSchedule::create($validated);

        return redirect()
            ->route('admin.monitoring.doctor-schedules.index')
            ->with('success', 'Jadwal dokter berhasil ditambahkan.');
    }

    public function edit(DoctorSchedule $doctorSchedule)
    {
        $doctors = User::where('role', 'dokter')
            ->whereNotNull('specialization')
            ->orderBy('name')
            ->get();

        return view(
            'admin.monitoring.doctor-schedules.edit',
            compact('doctorSchedule', 'doctors')
        );
    }

    public function update(Request $request, DoctorSchedule $doctorSchedule)
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'schedule_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $doctor = User::where('id', $validated['doctor_id'])
            ->where('role', 'dokter')
            ->whereNotNull('specialization')
            ->exists();

        if (!$doctor) {
            return back()->withErrors([
                'doctor_id' => 'Dokter yang dipilih tidak valid.',
            ])->withInput();
        }

        if ($validated['end_time'] <= $validated['start_time']) {
            return back()->withErrors([
                'end_time' => 'Jam selesai harus lebih besar dari jam mulai.',
            ])->withInput();
        }

        if ($this->hasConflict($validated, $doctorSchedule->id)) {
            return back()->withErrors([
                'start_time' => 'Jadwal dokter bertabrakan dengan jadwal lain pada tanggal tersebut.',
            ])->withInput();
        }

        $doctorSchedule->update($validated);

        return redirect()
            ->route('admin.monitoring.doctor-schedules.index')
            ->with('success', 'Jadwal dokter berhasil diperbarui.');
    }

    public function destroy(DoctorSchedule $doctorSchedule)
    {
        $doctorSchedule->delete();

        return redirect()
            ->route('admin.monitoring.doctor-schedules.index')
            ->with('success', 'Jadwal dokter berhasil dihapus.');
    }

    private function hasConflict(array $data, ?int $exceptId = null): bool
    {
        $query = DoctorSchedule::where('doctor_id', $data['doctor_id'])
            ->whereDate('schedule_date', $data['schedule_date'])
            ->whereTime('start_time', '<', $data['end_time'])
            ->whereTime('end_time', '>', $data['start_time']);

        if ($exceptId) {
            $query->where('id', '!=', $exceptId);
        }

        return $query->exists();
    }
}
