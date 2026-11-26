<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Visit;
use App\Models\Patient;
use App\Models\Examination;
use App\Models\DoctorSchedule;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalDoctors = User::where('role', 'dokter')->count();

        $totalNurses = User::where('role', 'perawat')->count();

        $totalPharmacy = User::where('role', 'farmasi')->count();

        $totalAdministrations = User::where('role', 'administrasi')->count();

        $totalPatients = Patient::count();

        $totalVisits = Visit::count();

        return view('admin.dashboard', compact(
            'totalDoctors',
            'totalNurses',
            'totalPharmacy',
            'totalAdministrations',
            'totalPatients',
            'totalVisits'
        ));
    }

    public function perawat()
    {
        $today = now()->toDateString();

        $waitingPatients = Visit::with([
            'patient',
            'doctor',
        ])
            ->whereDate('visit_date', $today)
            ->where('status', 'menunggu')
            ->orderBy('queue_number')
            ->get();

        $examiningPatients = Visit::with([
            'patient',
            'doctor',
        ])
            ->whereDate('visit_date', $today)
            ->where('status', 'diperiksa perawat')
            ->orderBy('queue_number')
            ->get();

        // Pasien yang sudah selesai diperiksa perawat dan diteruskan ke dokter/farmasi/selesai
        $completedPatients = Visit::whereDate('visit_date', $today)
            ->whereIn('status', [
                'menunggu dokter',
                'diperiksa dokter',
                'menunggu farmasi',
                'obat diproses',
                'selesai',
            ])
            ->whereHas('nursingAssessment')
            ->count();

        return view('perawat.dashboard', compact(
            'waitingPatients',
            'examiningPatients',
            'completedPatients'
        ));
    }

    public function farmasi()
    {
        return app(PharmacyController::class)->dashboard();
    }

    public function dokterBySpecialization()
    {
        $doctor = auth()->user();

        // Identitas spesialisasi dokter
        $specializations = [
            'umum' => [
                'label' => 'DOKTER UMUM',
                'description' => 'Kelola pemeriksaan dan pelayanan kesehatan pasien umum.',
            ],
            'anak' => [
                'label' => 'DOKTER SPESIALIS ANAK',
                'description' => 'Kelola pemeriksaan kesehatan anak dan pemantauan tumbuh kembang.',
            ],
            'penyakit-dalam' => [
                'label' => 'DOKTER SPESIALIS PENYAKIT DALAM',
                'description' => 'Kelola pemeriksaan dan pelayanan penyakit dalam.',
            ],
            'bedah' => [
                'label' => 'DOKTER SPESIALIS BEDAH',
                'description' => 'Kelola pemeriksaan dan pelayanan bedah pasien.',
            ],
            'jantung' => [
                'label' => 'DOKTER SPESIALIS JANTUNG',
                'description' => 'Kelola pemeriksaan dan pelayanan kesehatan jantung.',
            ],
            'mata' => [
                'label' => 'DOKTER SPESIALIS MATA',
                'description' => 'Kelola pemeriksaan dan pelayanan kesehatan mata.',
            ],
            'gigi' => [
                'label' => 'DOKTER GIGI',
                'description' => 'Kelola pemeriksaan dan pelayanan kesehatan gigi.',
            ],
            'kandungan' => [
                'label' => 'DOKTER SPESIALIS KANDUNGAN',
                'description' => 'Kelola pemeriksaan kesehatan ibu dan kandungan.',
            ],
        ];

        $specialization = $specializations[$doctor->specialization] ?? null;

        if (!$specialization) {
            abort(403, 'Spesialisasi dokter belum ditentukan.');
        }

        // Antrean pasien yang ditugaskan kepada dokter ini
        $visits = Visit::with([
            'patient',
            'nursingAssessment.nurse',
        ])
            ->where('doctor_id', $doctor->id)
            ->whereDate('visit_date', today())
            ->whereIn('status', [
                'menunggu dokter',
                'diperiksa dokter',
            ])
            ->orderBy('queue_number')
            ->get();

        // Total pasien unik yang pernah ditugaskan kepada dokter ini
        $totalPatients = Visit::where('doctor_id', $doctor->id)
            ->distinct()
            ->count('patient_id');

        // Pemeriksaan dokter hari ini
        $todayExaminations = Examination::where('doctor_id', $doctor->id)
            ->whereDate('examination_date', today())
            ->count();

        // Antrean yang masih menunggu pemeriksaan dokter
        $waitingPatients = Visit::where('doctor_id', $doctor->id)
            ->whereDate('visit_date', today())
            ->where('status', 'menunggu dokter')
            ->count();
        $doctorSchedules = $doctor->doctorSchedules()
            ->whereDate('schedule_date', '>=', today())
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get();

        return view('dokter.dashboard', compact(
            'doctor',
            'specialization',
            'visits',
            'totalPatients',
            'todayExaminations',
            'waitingPatients',
            'doctorSchedules'
        ));

        $doctorSchedules = DoctorSchedule::where('doctor_id', $doctor->id)
            ->whereDate('schedule_date', '>=', today())
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->limit(10)
            ->get();
    }

    
}