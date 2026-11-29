<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\RoleRedirectController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\DoctorPatientController;
use App\Http\Controllers\NursePatientController;
use App\Http\Controllers\AdministrationDashboardController;
use App\Http\Controllers\AdministrationRegistrationController;
use App\Http\Controllers\AdministrationPatientController;
use App\Http\Controllers\InpatientDischargeController;
use App\Http\Controllers\NursingAssessmentController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\AdminInpatientRoomController;
use App\Http\Controllers\AdminMonitoringController;
use App\Http\Controllers\AdminMedicalRecordController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ServiceTariffController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\MedicineStockController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\AccountingController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\OperationalExpenseController;
use App\Http\Controllers\AccountingReportController;
use App\Http\Controllers\AdminDoctorScheduleController;
use App\Http\Controllers\InpatientAdministrationDashboardController;
use App\Http\Controllers\InpatientAdmissionController;
use App\Http\Controllers\InpatientNurseController;
use App\Http\Controllers\InpatientDoctorController;




/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth.login');
})->name('login');


/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [RoleRedirectController::class, 'redirect'])
    ->middleware('auth')
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [
        AdminDashboardController::class,
        'index'
    ])->name('admin.dashboard');

    Route::get('/admin/monitoring', function () {
        return view('admin.monitoring');
    })->name('admin.monitoring');

    Route::get('/admin/medical-records', [
    AdminMedicalRecordController::class,
    'index'
    ])->name('admin.medical-records.index');
    
    Route::get('/admin/medical-records/{patient}', [
        AdminMedicalRecordController::class,
        'show'
    ])->name('admin.medical-records.show');

    Route::get('/doctors',
        [DashboardController::class, 'doctors']
    )->name('admin.doctors');

    Route::get('/nurses',
        [DashboardController::class, 'nurses']
    )->name('admin.nurses');

    Route::get('/pharmacy',
        [DashboardController::class, 'pharmacy']
    )->name('admin.pharmacy');

    Route::get('/administrations',
        [DashboardController::class, 'administrations']
    )->name('admin.administrations');

    Route::get('/patients',
        [DashboardController::class, 'patients']
    )->name('admin.patients');

    Route::get('/visits',
        [DashboardController::class, 'visits']
    )->name('admin.visits');

    // BACK OFFICE
    Route::get('/admin/back-office', function () {
        return view('admin.back-office');
    })->name('admin.back-office');

    // INVENTORY / PERGERAKAN STOK

    Route::get('/admin/stock-movements', [
        MedicineStockController::class,
        'index'
    ])->name('admin.medicines.stock');

    Route::post('/admin/stock-movements', [
        MedicineStockController::class,
        'store'
    ])->name('admin.medicines.stock.store');

        /*
    |--------------------------------------------------------------------------
    | PURCHASE - BACK OFFICE
    |--------------------------------------------------------------------------
    */

    // Dashboard Purchase
    Route::get('/admin/purchase', [
        PurchaseController::class,
        'dashboard'
    ])->name('admin.purchase.dashboard');

    // SUPPLIER
    Route::get('/admin/purchase/suppliers', [
        PurchaseController::class,
        'suppliers'
    ])->name('admin.purchase.suppliers.index');

    Route::get('/admin/purchase/suppliers/create', [
        PurchaseController::class,
        'createSupplier'
    ])->name('admin.purchase.suppliers.create');

    Route::post('/admin/purchase/suppliers', [
        PurchaseController::class,
        'storeSupplier'
    ])->name('admin.purchase.suppliers.store');

    Route::get('/admin/purchase/suppliers/{supplier}/edit', [
        PurchaseController::class,
        'editSupplier'
    ])->name('admin.purchase.suppliers.edit');

    Route::put('/admin/purchase/suppliers/{supplier}', [
        PurchaseController::class,
        'updateSupplier'
    ])->name('admin.purchase.suppliers.update');

    // PURCHASE ORDER
    Route::get('/admin/purchase/orders', [
        PurchaseController::class,
        'orders'
    ])->name('admin.purchase.orders.index');

    Route::get('/admin/purchase/orders/create', [
        PurchaseController::class,
        'createOrder'
    ])->name('admin.purchase.orders.create');

    Route::post('/admin/purchase/orders', [
        PurchaseController::class,
        'storeOrder'
    ])->name('admin.purchase.orders.store');

    Route::get('/admin/purchase/orders/{purchaseOrder}', [
        PurchaseController::class,
        'showOrder'
    ])->name('admin.purchase.orders.show');

    Route::post('/admin/purchase/orders/{purchaseOrder}/send', [
        PurchaseController::class,
        'sendOrder'
    ])->name('admin.purchase.orders.send');

    Route::post('/admin/purchase/orders/{purchaseOrder}/cancel', [
        PurchaseController::class,
        'cancelOrder'
    ])->name('admin.purchase.orders.cancel');

    // PENERIMAAN BARANG
    Route::get('/admin/purchase/receipts', [
        PurchaseController::class,
        'receipts'
    ])->name('admin.purchase.receipts.index');

    Route::get('/admin/purchase/orders/{purchaseOrder}/receive', [
        PurchaseController::class,
        'createReceipt'
    ])->name('admin.purchase.receipts.create');

    Route::post('/admin/purchase/orders/{purchaseOrder}/receive', [
        PurchaseController::class,
        'storeReceipt'
    ])->name('admin.purchase.receipts.store');

    // ACCOUNTING
    Route::get('/admin/accounting', [
        AccountingController::class,
        'dashboard'
    ])->name('admin.accounting.dashboard');

    // ACCOUNTING - PEMBAYARAN SUPPLIER
    Route::get('/admin/accounting/supplier-payments', [
        SupplierPaymentController::class,
        'index'
    ])->name('admin.accounting.supplier-payments.index');

    Route::get('/admin/accounting/supplier-payments/{purchaseOrder}/create', [
        SupplierPaymentController::class,
        'create'
    ])->name('admin.accounting.supplier-payments.create');

    Route::post('/admin/accounting/supplier-payments/{purchaseOrder}', [
        SupplierPaymentController::class,
        'store'
    ])->name('admin.accounting.supplier-payments.store');

    // ACCOUNTING - BIAYA OPERASIONAL
    Route::get('/admin/accounting/operational-expenses', [
        OperationalExpenseController::class,
        'index'
    ])->name('admin.accounting.operational-expenses.index');

    Route::get('/admin/accounting/operational-expenses/create', [
        OperationalExpenseController::class,
        'create'
    ])->name('admin.accounting.operational-expenses.create');

    Route::post('/admin/accounting/operational-expenses', [
        OperationalExpenseController::class,
        'store'
    ])->name('admin.accounting.operational-expenses.store');

    Route::get('/admin/accounting/operational-expenses/{operationalExpense}/edit', [
        OperationalExpenseController::class,
        'edit'
    ])->name('admin.accounting.operational-expenses.edit');

    Route::put('/admin/accounting/operational-expenses/{operationalExpense}', [
        OperationalExpenseController::class,
        'update'
    ])->name('admin.accounting.operational-expenses.update');

    Route::delete('/admin/accounting/operational-expenses/{operationalExpense}', [
        OperationalExpenseController::class,
        'destroy'
    ])->name('admin.accounting.operational-expenses.destroy');

    // MANAJEMEN AKUN PETUGAS
    Route::get('/admin/users', [
        AdminUserController::class,
        'index'
    ])->name('admin.users.index');

    Route::get('/admin/users/create', [
        AdminUserController::class,
        'create'
    ])->name('admin.users.create');

    Route::post('/admin/users', [
        AdminUserController::class,
        'store'
    ])->name('admin.users.store');

    Route::get('/admin/users/{user}/edit', [
        AdminUserController::class,
        'edit'
    ])->name('admin.users.edit');

    Route::put('/admin/users/{user}', [
        AdminUserController::class,
        'update'
    ])->name('admin.users.update');


    // MANAJEMEN KAMAR RAWAT INAP
    Route::prefix('/admin/inpatient-rooms')
        ->name('admin.inpatient-rooms.')
        ->controller(AdminInpatientRoomController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');

            Route::get('/{inpatientRoom}', 'show')->name('show');
            Route::get('/{inpatientRoom}/edit', 'edit')->name('edit');
            Route::put('/{inpatientRoom}', 'update')->name('update');
            Route::delete('/{inpatientRoom}', 'destroy')->name('destroy');

            Route::post('/{inpatientRoom}/beds', 'storeBed')->name('beds.store');
            Route::put('/{inpatientRoom}/beds/{bed}', 'updateBed')->name('beds.update');
            Route::delete('/{inpatientRoom}/beds/{bed}', 'destroyBed')->name('beds.destroy');
        });


});

/*
|--------------------------------------------------------------------------
| ADMIN MONITORING
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get(
        '/admin/monitoring',
        [AdminMonitoringController::class, 'dashboard']
    )->name('admin.monitoring.dashboard');


    Route::get(
        '/admin/monitoring/doctors',
        [AdminMonitoringController::class, 'doctors']
    )->name('admin.monitoring.doctors');


    Route::get(
        '/admin/monitoring/nurses',
        [AdminMonitoringController::class, 'nurses']
    )->name('admin.monitoring.nurses');


    Route::get(
        '/admin/monitoring/administrations',
        [AdminMonitoringController::class, 'administrations']
    )->name('admin.monitoring.administrations');


    Route::get(
        '/admin/monitoring/pharmacies',
        [AdminMonitoringController::class, 'pharmacies']
    )->name('admin.monitoring.pharmacies');


    Route::get(
        '/admin/monitoring/patients',
        [AdminMonitoringController::class, 'patients']
    )->name('admin.monitoring.patients');


    Route::get(
        '/admin/monitoring/visits',
        [AdminMonitoringController::class, 'visits']
    )->name('admin.monitoring.visits');

    // ACCOUNTING - LAPORAN KEUANGAN
    Route::get('/admin/accounting/reports', [
        AccountingReportController::class,
        'index'
    ])->name('admin.accounting.reports.index');


    // MANAJEMEN JADWAL DOKTER
    Route::prefix('/admin/monitoring/doctor-schedules')
        ->name('admin.monitoring.doctor-schedules.')
        ->controller(AdminDoctorScheduleController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{doctorSchedule}/edit', 'edit')->name('edit');
            Route::put('/{doctorSchedule}', 'update')->name('update');
            Route::delete('/{doctorSchedule}', 'destroy')->name('destroy');
        });


});

/*
|--------------------------------------------------------------------------
| ADMIN IMPERSONATION
|--------------------------------------------------------------------------
*/


Route::middleware('auth')->group(function () {

    // Kembali ke akun admin
    Route::post('/admin/impersonate/stop', [
        ImpersonationController::class,
        'stop'
    ])->name('admin.impersonate.stop');

    // Masuk sebagai user pilihan
    Route::post('/admin/impersonate/{user}', [
        ImpersonationController::class,
        'start'
    ])->name('admin.impersonate.start');

});




/*
|--------------------------------------------------------------------------
| ADMINISTRASI
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:administrasi'])->group(function () {

    // ==============================
    // DASHBOARD ADMINISTRASI
    // ==============================

    Route::get(
        '/administrasi/dashboard',
        [AdministrationDashboardController::class, 'index']
    )->name('administrasi.dashboard');


    // ==============================
    // PENDAFTARAN / KUNJUNGAN
    // ==============================

    // Daftar seluruh kunjungan
    Route::get(
        '/administrasi/registrations',
        [AdministrationRegistrationController::class, 'index']
    )->name('administrasi.registrations.index');

    // Form pendaftaran kunjungan
    Route::get(
        '/administrasi/registrations/create',
        [AdministrationRegistrationController::class, 'create']
    )->name('administrasi.registrations.create');

    // Simpan pendaftaran kunjungan
    Route::post(
        '/administrasi/registrations',
        [AdministrationRegistrationController::class, 'store']
    )->name('administrasi.registrations.store');

    Route::get(
        '/administrasi/available-doctors',
        [AdministrationRegistrationController::class, 'availableDoctors']
    )->name('administrasi.registrations.available-doctors');


    // ==============================
    // DATA MASTER PASIEN
    // ==============================

    Route::get(
        '/administrasi/patients',
        [AdministrationPatientController::class, 'index']
    )->name('administrasi.patients.index');

    Route::get(
        '/administrasi/patients/{patient}',
        [AdministrationPatientController::class, 'show']
    )->name('administrasi.patients.show');

});


/*
|--------------------------------------------------------------------------
| ADMINISTRASI RAWAT INAP
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:administrasi_rawat_inap'])
    ->prefix('administrasi-rawat-inap')
    ->name('administrasi_rawat_inap.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [
            InpatientAdministrationDashboardController::class,
            'index'
        ])->name('dashboard');

        // Daftar penerimaan pasien
        Route::get('/penerimaan', [
            InpatientAdmissionController::class,
            'index'
        ])->name('admissions.index');

        // Form penerimaan pasien dari IGD atau rawat jalan
        Route::get('/penerimaan/{sourceType}/{sourceId}', [
            InpatientAdmissionController::class,
            'create'
        ])->name('admissions.create');

        // Simpan penerimaan pasien
        Route::post('/penerimaan/{sourceType}/{sourceId}', [
            InpatientAdmissionController::class,
            'store'
        ])->name('admissions.store');

        // Daftar pengajuan kepulangan pasien
        Route::get('/kepulangan', [
            InpatientDischargeController::class,
            'index'
        ])->name('discharges.index');

        // Konfirmasi kepulangan pasien
        Route::post('/kepulangan/{admission}/konfirmasi', [
            InpatientDischargeController::class,
            'confirm'
        ])->name('discharges.confirm');

    });

/*
|--------------------------------------------------------------------------
| DOKTER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:dokter'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard Dokter Berdasarkan Spesialisasi
    |--------------------------------------------------------------------------
    */

    Route::get('/dokter/umum/dashboard', [
        DashboardController::class,
        'dokterBySpecialization'
    ])->name('dokter.umum.dashboard');

    Route::get('/dokter/anak/dashboard', [
        DashboardController::class,
        'dokterBySpecialization'
    ])->name('dokter.anak.dashboard');

    Route::get('/dokter/penyakit-dalam/dashboard', [
        DashboardController::class,
        'dokterBySpecialization'
    ])->name('dokter.penyakit-dalam.dashboard');

    Route::get('/dokter/bedah/dashboard', [
        DashboardController::class,
        'dokterBySpecialization'
    ])->name('dokter.bedah.dashboard');

    Route::get('/dokter/jantung/dashboard', [
        DashboardController::class,
        'dokterBySpecialization'
    ])->name('dokter.jantung.dashboard');

    Route::get('/dokter/mata/dashboard', [
        DashboardController::class,
        'dokterBySpecialization'
    ])->name('dokter.mata.dashboard');

    Route::get('/dokter/gigi/dashboard', [
        DashboardController::class,
        'dokterBySpecialization'
    ])->name('dokter.gigi.dashboard');

    Route::get('/dokter/kandungan/dashboard', [
        DashboardController::class,
        'dokterBySpecialization'
    ])->name('dokter.kandungan.dashboard');

    /*
    |--------------------------------------------------------------------------
    | Daftar Pasien Dokter
    |--------------------------------------------------------------------------
    */

    // Menampilkan pasien yang masih perlu diperiksa
    Route::get('/dokter/patients', [
        DoctorPatientController::class,
        'index'
    ])->name('dokter.patients.index');


    /*
    |--------------------------------------------------------------------------
    | Hasil Pemeriksaan Dokter
    |--------------------------------------------------------------------------
    */

    // Menampilkan pasien yang pemeriksaannya sudah selesai
    // Route ini hanya boleh ditulis satu kali
    // Letakkan sebelum route /{patient}
    Route::get('/dokter/patients/results', [
        DoctorPatientController::class,
        'results'
    ])->name('dokter.patients.results');


    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Dokter
    |--------------------------------------------------------------------------
    */

    // Menampilkan form pemeriksaan sesuai spesialisasi dokter
    Route::get('/dokter/patients/{patient}/examination', [
        ExaminationController::class,
        'create'
    ])
        ->whereNumber('patient')
        ->name('dokter.examinations.create');

    // Menyimpan hasil pemeriksaan dokter
    Route::post('/dokter/patients/{patient}/examination', [
        ExaminationController::class,
        'store'
    ])
        ->whereNumber('patient')
        ->name('dokter.examinations.store');


    /*
    |--------------------------------------------------------------------------
    | Detail Pasien
    |--------------------------------------------------------------------------
    */

    // Menampilkan detail pasien
    // whereNumber() mencegah "results" dianggap sebagai ID pasien
    Route::get('/dokter/patients/{patient}', [
        DoctorPatientController::class,
        'show'
    ])
        ->whereNumber('patient')
        ->name('dokter.patients.show');

});

/*
|--------------------------------------------------------------------------
| DOKTER RAWAT INAP
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:dokter_rawat_inap'])
    ->prefix('dokter/rawat-inap')
    ->name('dokter_rawat_inap.')
    ->group(function () {

        Route::get('/dashboard', [
            InpatientDoctorController::class,
            'dashboard'
        ])->name('dashboard');

        Route::get('/pasien/{admission}', [
            InpatientDoctorController::class,
            'show'
        ])->name('patients.show');

        Route::get('/pasien/{admission}/visite', [
            InpatientDoctorController::class,
            'createVisit'
        ])->name('visits.create');

        Route::post('/pasien/{admission}/visite', [
            InpatientDoctorController::class,
            'storeVisit'
        ])->name('visits.store');

        Route::get('/pasien/{admission}/pengajuan-pulang', [
            InpatientDoctorController::class,
            'createDischarge'
        ])->name('discharges.create');

        Route::post('/pasien/{admission}/pengajuan-pulang', [
            InpatientDoctorController::class,
            'storeDischarge'
        ])->name('discharges.store');


    });

/*
|--------------------------------------------------------------------------
| DOKTER IGD
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:dokter_igd'])->group(function () {

    Route::get('/dokter-igd/dashboard', [
        \App\Http\Controllers\IgdDoctorController::class,
        'dashboard'
    ])->name('dokter_igd.dashboard');

    Route::get('/dokter-igd/kunjungan/{visit}', [
        \App\Http\Controllers\IgdDoctorController::class,
        'show'
    ])->name('dokter_igd.visits.show');

    Route::get('/dokter-igd/kunjungan/{visit}/pemeriksaan', [
        \App\Http\Controllers\IgdDoctorController::class,
        'examination'
    ])->name('dokter_igd.visits.examination');

    Route::post('/dokter-igd/kunjungan/{visit}/pemeriksaan', [
        \App\Http\Controllers\IgdDoctorController::class,
        'storeExamination'
    ])->name('dokter_igd.visits.examination.store');

});



/*
|--------------------------------------------------------------------------
| PERAWAT IGD
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:perawat_igd'])->group(function () {

    Route::get('/perawat-igd/dashboard', [
        \App\Http\Controllers\IgdNurseController::class,
        'dashboard'
    ])->name('perawat_igd.dashboard');

    Route::get('/perawat-igd/pendaftaran', [
        \App\Http\Controllers\IgdNurseController::class,
        'create'
    ])->name('perawat_igd.visits.create');

    Route::post('/perawat-igd/pendaftaran', [
        \App\Http\Controllers\IgdNurseController::class,
        'store'
    ])->name('perawat_igd.visits.store');

    Route::get('/perawat-igd/kunjungan/{visit}', [
        \App\Http\Controllers\IgdNurseController::class,
        'show'
    ])->name('perawat_igd.visits.show');

    Route::get('/perawat-igd/kunjungan/{visit}/triase', [
        \App\Http\Controllers\IgdNurseController::class,
        'triage'
    ])->name('perawat_igd.visits.triage');

    Route::post('/perawat-igd/kunjungan/{visit}/triase', [
        \App\Http\Controllers\IgdNurseController::class,
        'storeTriage'
    ])->name('perawat_igd.visits.triage.store');

});





/*
|--------------------------------------------------------------------------
| PERAWAT
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:perawat'])->group(function () {

    // Dashboard Perawat
    Route::get(
        '/perawat/dashboard',
        [DashboardController::class, 'perawat']
    )->name('perawat.dashboard');

    // Pemeriksaan awal / tanda vital pasien
    Route::get(
        '/perawat/visits/{visit}/nursing',
        [NursingAssessmentController::class, 'create']
    )->name('perawat.nursing.create');

    Route::post(
        '/perawat/visits/{visit}/nursing',
        [NursingAssessmentController::class, 'store']
    )->name('perawat.nursing.store');

    // Daftar kunjungan pasien
    Route::get(
        '/perawat/visits',
        [VisitController::class, 'index']
    )->name('perawat.visits.index');

    // Detail kunjungan
    Route::get(
        '/perawat/visits/{visit}',
        [VisitController::class, 'show']
    )->name('perawat.visits.show');

    // Update status kunjungan
    Route::patch(
        '/perawat/visits/{visit}/status',
        [VisitController::class, 'updateStatus']
    )->name('perawat.visits.update-status');

    // Halaman nursing
    Route::get('/perawat/nursing', function () {
        return view('perawat.nursing.index');
    })->name('perawat.nursing.index');

    // Catatan perawat
    Route::get('/perawat/notes', function () {
        return view('perawat.notes.index');
    })->name('perawat.notes.index');
});

/*
|--------------------------------------------------------------------------
| PERAWAT RAWAT INAP
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:perawat_rawat_inap'])
    ->prefix('perawat-rawat-inap')
    ->name('perawat_rawat_inap.')
    ->group(function () {

        Route::get('/dashboard', [
            InpatientNurseController::class,
            'dashboard'
        ])->name('dashboard');

        Route::get('/pasien/{admission}', [
            InpatientNurseController::class,
            'show'
        ])->name('patients.show');
        
        Route::get('/pasien/{admission}/asesmen', [
            InpatientNurseController::class,
            'createAssessment'
        ])->name('assessments.create');

        Route::post('/pasien/{admission}/asesmen', [
            InpatientNurseController::class,
            'storeAssessment'
        ])->name('assessments.store');

        Route::get('/pasien/{admission}/catatan-soap', [
            InpatientNurseController::class,
            'createNote'
        ])->name('notes.create');

        Route::post('/pasien/{admission}/catatan-soap', [
            InpatientNurseController::class,
            'storeNote'
        ])->name('notes.store');

    });
/*
|--------------------------------------------------------------------------
| FARMASI
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:farmasi'])->group(function () {

    // Dashboard Farmasi
    Route::get(
        '/farmasi/dashboard',
        [PharmacyController::class, 'dashboard']
    )->name('farmasi.dashboard');

    // Antrean resep obat dari dokter
    Route::get(
        '/farmasi/prescriptions',
        [PharmacyController::class, 'index']
    )->name('farmasi.prescriptions.index');

    // Riwayat resep obat selesai
    Route::get(
        '/farmasi/prescriptions/history',
        [PharmacyController::class, 'history']
    )->name('farmasi.prescriptions.history');

    // Detail resep pasien & pemrosesan obat
    Route::get(
        '/farmasi/prescriptions/{visit}',
        [PharmacyController::class, 'show']
    )->name('farmasi.prescriptions.show');

    // Proses / racik obat
    Route::post(
        '/farmasi/prescriptions/{visit}/process',
        [PharmacyController::class, 'process']
    )->name('farmasi.prescriptions.process');

    // Selesaikan penyerahan obat ke pasien
    Route::post(
        '/farmasi/prescriptions/{visit}/complete',
        [PharmacyController::class, 'complete']
    )->name('farmasi.prescriptions.complete');

});


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| MASTER OBAT
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/medicines', [
        MedicineController::class,
        'index'
    ])->name('admin.medicines.index');

    Route::get('/admin/medicines/create', [
        MedicineController::class,
        'create'
    ])->name('admin.medicines.create');

    Route::post('/admin/medicines', [
        MedicineController::class,
        'store'
    ])->name('admin.medicines.store');

    Route::get('/admin/medicines/{medicine}/edit', [
        MedicineController::class,
        'edit'
    ])->name('admin.medicines.edit');

    Route::put('/admin/medicines/{medicine}', [
        MedicineController::class,
        'update'
    ])->name('admin.medicines.update');

    Route::delete('/admin/medicines/{medicine}', [
        MedicineController::class,
        'destroy'
    ])->name('admin.medicines.destroy');

});

/*
|--------------------------------------------------------------------------
| MASTER TARIF LAYANAN
|--------------------------------------------------------------------------
*/

Route::get('/admin/service-tariffs', [
    ServiceTariffController::class,
    'index'
])->name('admin.service-tariffs.index');

Route::get('/admin/service-tariffs/create', [
    ServiceTariffController::class,
    'create'
])->name('admin.service-tariffs.create');

Route::post('/admin/service-tariffs', [
    ServiceTariffController::class,
    'store'
])->name('admin.service-tariffs.store');

Route::get('/admin/service-tariffs/{serviceTariff}/edit', [
    ServiceTariffController::class,
    'edit'
])->name('admin.service-tariffs.edit');

Route::put('/admin/service-tariffs/{serviceTariff}', [
    ServiceTariffController::class,
    'update'
])->name('admin.service-tariffs.update');

Route::delete('/admin/service-tariffs/{serviceTariff}', [
    ServiceTariffController::class,
    'destroy'
])->name('admin.service-tariffs.destroy');




// ==========================================
// ROUTE KASIR
// ==========================================

Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {

        Route::get('/dashboard', [
            KasirController::class,
            'dashboard'
        ])->name('dashboard');

        Route::get('/invoices/{invoice}', [
            CashierController::class,
            'show'
        ])->name('invoices.show');

        Route::post('/invoices/{invoice}/payment', [
            CashierController::class,
            'payment'
        ])->name('invoices.payment');

        Route::post('/invoices/{invoice}/qris', [
            CashierController::class,
            'createQris'
        ])->name('invoices.qris');

    });

    // Webhook Midtrans
Route::post('/midtrans/notification', [
    MidtransWebhookController::class,
    'handle'
])->name('midtrans.notification');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';