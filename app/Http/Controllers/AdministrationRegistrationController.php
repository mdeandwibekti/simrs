<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DoctorSchedule;

class AdministrationRegistrationController extends Controller
{
    public function index()
    {
        $visits = Visit::with([
            'patient',
            'doctor',
            'registrationOfficer',
        ])
            ->latest('visit_date')
            ->latest()
            ->get();

        return view(
            'administrasi.registrations.index',
            compact('visits')
        );
    }


    public function create()
    {
        $selectedDate = request('visit_date', old('visit_date', today()->toDateString()));

        $doctorSchedules = DoctorSchedule::with('doctor')
            ->whereDate('schedule_date', $selectedDate)
            ->whereHas('doctor', function ($query) {
                $query->where('role', 'dokter')
                    ->whereNotNull('specialization');
            })
            ->orderBy('start_time')
            ->get();

        return view(
            'administrasi.registrations.create',
            compact('doctorSchedules', 'selectedDate')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            // =========================
            // DATA PASIEN
            // =========================

            'nik' => [
                'required',
                'string',
                'digits:16',
                'unique:patients,nik',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'birth_date' => [
                'required',
                'date',
            ],

            'gender' => [
                'required',
                'in:Laki-laki,Perempuan',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'blood_type' => [
                'nullable',
                'in:A,B,AB,O',
            ],

            'allergies' => [
                'nullable',
                'string',
            ],


            // =========================
            // DATA KUNJUNGAN
            // =========================

            'doctor_id' => [
                'required',
                'exists:users,id',
            ],

            'visit_date' => [
                'required',
                'date',
            ],

            'complaint' => [
                'required',
                'string',
                'max:5000',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);


        // Pastikan dokter benar-benar role dokter
        $doctor = User::where('id', $validated['doctor_id'])
            ->where('role', 'dokter')
            ->first();

        if (!$doctor) {

            return back()
                ->withErrors([
                    'doctor_id' => 'Dokter yang dipilih tidak valid.',
                ])
                ->withInput();
        }

        // Pastikan dokter memiliki jadwal pada tanggal kunjungan
        $hasSchedule = DoctorSchedule::where('doctor_id', $validated['doctor_id'])
            ->whereDate('schedule_date', $validated['visit_date'])
            ->exists();

        if (!$hasSchedule) {
            return back()
                ->withErrors([
                    'doctor_id' => 'Dokter tidak memiliki jadwal praktik pada tanggal kunjungan yang dipilih.',
                ])
                ->withInput();
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN PASIEN + KUNJUNGAN
        |--------------------------------------------------------------------------
        |
        | Menggunakan transaction agar apabila pembuatan kunjungan gagal,
        | data pasien juga tidak tersimpan setengah.
        |
        */

        DB::transaction(function () use ($validated) {

            // =========================
            // 1. BUAT PASIEN
            // =========================

            $patient = Patient::create([
                'nik' => $validated['nik'],
                'name' => $validated['name'],
                'birth_date' => $validated['birth_date'],
                'gender' => $validated['gender'],
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'blood_type' => $validated['blood_type'] ?? null,
                'allergies' => $validated['allergies'] ?? null,
                'doctor_id' => $validated['doctor_id'],
            ]);


            // =========================
            // 2. GENERATE NOMOR ANTRIAN
            // =========================

            $lastVisit = Visit::where(
                    'doctor_id',
                    $validated['doctor_id']
                )
                ->whereDate(
                    'visit_date',
                    $validated['visit_date']
                )
                ->orderByDesc('id')
                ->first();


            if ($lastVisit) {

                $queueNumber =
                    (int) $lastVisit->queue_number + 1;

            } else {

                $queueNumber = 1;

            }


            // =========================
            // 3. BUAT KUNJUNGAN
            // =========================

            Visit::create([
                'patient_id' => $patient->id,
                'doctor_id' => $validated['doctor_id'],
                'registration_officer_id' => auth()->id(),
                'visit_date' => $validated['visit_date'],
                'queue_number' => $queueNumber,
                'complaint' => $validated['complaint'],
                'status' => 'menunggu',
                'notes' => $validated['notes'] ?? null,
            ]);
        });


        return redirect()
            ->route('administrasi.registrations.index')
            ->with(
                'success',
                'Pasien berhasil didaftarkan dan nomor antrean berhasil dibuat.'
            );
    }

    public function availableDoctors(Request $request)
    {
        $validated = $request->validate([
            'visit_date' => ['required', 'date'],
        ]);

        $schedules = DoctorSchedule::with('doctor')
            ->whereDate('schedule_date', $validated['visit_date'])
            ->whereHas('doctor', function ($query) {
                $query->where('role', 'dokter')
                    ->whereNotNull('specialization');
            })
            ->orderBy('start_time')
            ->get();

        return response()->json(
            $schedules->map(function ($schedule) {
                return [
                    'doctor_id' => $schedule->doctor_id,
                    'doctor_name' => $schedule->doctor->name,
                    'specialization' => $schedule->doctor->specialization,
                    'start_time' => substr($schedule->start_time, 0, 5),
                    'end_time' => substr($schedule->end_time, 0, 5),
                    'notes' => $schedule->notes,
                ];
            })->values()
        );
    }
}