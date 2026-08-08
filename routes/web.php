<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProfileController;

// Patient
use App\Http\Controllers\Patient\DashboardController;
use App\Http\Controllers\Patient\NearbyController;
use App\Http\Controllers\Patient\AppointmentController;
use App\Http\Controllers\Patient\NurseController;
use App\Http\Controllers\Patient\WalletController;
use App\Http\Controllers\Patient\RecordController;
use App\Http\Controllers\Patient\AskController;
use App\Http\Controllers\Patient\ProfileController as PatientProfileController;
use App\Http\Controllers\Patient\SavedAddressController;
use App\Http\Controllers\Patient\ServiceRequestController;
use App\Http\Controllers\Patient\LabBookingController;
use App\Http\Controllers\Patient\MedicineRequestController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ClinicalRecordController;

// Doctor
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Doctor\AppointmentController as DoctorAppointmentController;
use App\Http\Controllers\Doctor\ConsultController;
use App\Http\Controllers\Doctor\PrescriptionController;
use App\Http\Controllers\Doctor\EarningsController;

// Nurse
use App\Http\Controllers\Nurse\DashboardController as NurseDashboardController;
use App\Http\Controllers\Nurse\JobController as NurseJobController;
use App\Http\Controllers\Nurse\MapController as NurseMapController;
use App\Http\Controllers\Nurse\EarningsController as NurseEarningsController;

// Therapist
use App\Http\Controllers\Therapist\DashboardController as TherapistDashboardController;
use App\Http\Controllers\Therapist\JobController as TherapistJobController;
use App\Http\Controllers\Therapist\MapController as TherapistMapController;
use App\Http\Controllers\Therapist\EarningsController as TherapistEarningsController;

// Hospital Admin
use App\Http\Controllers\HospitalAdmin\DashboardController as HospitalDashboardController;

// Lab Admin
use App\Http\Controllers\Lab\DashboardController as LabDashboardController;
use App\Http\Controllers\Lab\TestController as LabTestController;

// Pharmacy Admin
use App\Http\Controllers\Pharmacy\DashboardController as PharmacyDashboardController;
use App\Http\Controllers\Pharmacy\OrderController as PharmacyOrderController;
use App\Http\Controllers\Pharmacy\MedicineController as PharmacyMedicineController;
use App\Http\Controllers\Pharmacy\PrescriptionController as PharmacyPrescriptionController;
use App\Http\Controllers\Pharmacy\ScanController;

// System Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

// ─── Root ────────────────────────────────────────────────
Route::get('/', fn () => redirect()->route('login'));

// ─── Payments (IPN = no auth, no CSRF) ───────────────────
Route::post('/payments/ipn', [PaymentController::class, 'ipn'])->name('payments.ipn');
Route::middleware('auth')->group(function () {
    Route::get('/clinical/lab-results/{labBooking}', [ClinicalRecordController::class, 'labResult'])->name('clinical.lab-results.download');
    Route::get('/payments/result',            [PaymentController::class, 'result'])->name('payments.result');
    Route::get('/payments/{payment}',         [PaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{payment}/pay',    [PaymentController::class, 'pay'])->name('payments.pay');
    Route::post('/payments/{payment}/verify', [PaymentController::class, 'verify'])->name('payments.verify');
    Route::patch('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
});

// ─── Language switch ─────────────────────────────────────
Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'sw'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('language.switch');

// ─── Location (any authenticated user) ───────────────────
Route::middleware('auth')->post('/location/update', [LocationController::class, 'update'])->name('location.update');

// ─── Profile (all roles) ─────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',      [ProfileController::class, 'update'])->name('profile.update');
});

// ─── Patient ─────────────────────────────────────────────
Route::middleware(['auth', 'role:patient'])->group(function () {

    Route::get('/patient/dashboard', [DashboardController::class, 'index'])->name('patient.dashboard');

    // Nearby care (registered facilities + OpenStreetMap/Overpass)
    Route::get('/patient/nearby',                [NearbyController::class, 'index'])->name('patient.nearby');
    Route::get('/patient/nearby/search',         [NearbyController::class, 'search'])->name('patient.nearby.search');
    Route::get('/patient/nearby/labs',           [NearbyController::class, 'searchLabs'])->name('patient.nearby.labs');
    Route::get('/patient/nearby/pharmacies',     [NearbyController::class, 'searchPharmacies'])->name('patient.nearby.pharmacies');
    Route::get('/patient/facilities/{slug}',     [NearbyController::class, 'show'])->name('patient.facility.show');

    // Appointments
    Route::get('/patient/appointments',                              [AppointmentController::class, 'index'])->name('patient.appointments');
    Route::post('/patient/appointments',                             [AppointmentController::class, 'store'])->name('patient.appointments.store');
    Route::patch('/patient/appointments/{appointment}/cancel',       [AppointmentController::class, 'cancel'])->name('patient.appointments.cancel');

    // Saved Addresses
    Route::get('/patient/addresses',                                 [SavedAddressController::class, 'index'])->name('patient.addresses.index');
    Route::get('/patient/addresses/create',                          [SavedAddressController::class, 'create'])->name('patient.addresses.create');
    Route::post('/patient/addresses',                                [SavedAddressController::class, 'store'])->name('patient.addresses.store');
    Route::get('/patient/addresses/{address}/edit',                  [SavedAddressController::class, 'edit'])->name('patient.addresses.edit');
    Route::put('/patient/addresses/{address}',                       [SavedAddressController::class, 'update'])->name('patient.addresses.update');
    Route::delete('/patient/addresses/{address}',                    [SavedAddressController::class, 'destroy'])->name('patient.addresses.destroy');
    Route::patch('/patient/addresses/{address}/default',             [SavedAddressController::class, 'setDefault'])->name('patient.addresses.default');
    Route::patch('/patient/addresses/{address}/favourite',           [SavedAddressController::class, 'toggleFavourite'])->name('patient.addresses.favourite');

    // Service Requests
    Route::get('/patient/service-requests',                          [ServiceRequestController::class, 'index'])->name('patient.service-requests.index');
    Route::get('/patient/service-requests/create',                   [ServiceRequestController::class, 'create'])->name('patient.service-requests.create');
    Route::post('/patient/service-requests',                         [ServiceRequestController::class, 'store'])->name('patient.service-requests.store');
    Route::patch('/patient/service-requests/{serviceRequest}/cancel',[ServiceRequestController::class, 'cancel'])->name('patient.service-requests.cancel');

    // Lab Bookings
    Route::get('/patient/lab-bookings',                              [LabBookingController::class, 'index'])->name('patient.lab-bookings.index');
    Route::get('/patient/lab-bookings/create',                       [LabBookingController::class, 'create'])->name('patient.lab-bookings.create');
    Route::post('/patient/lab-bookings',                             [LabBookingController::class, 'store'])->name('patient.lab-bookings.store');
    Route::patch('/patient/lab-bookings/{labBooking}/cancel',        [LabBookingController::class, 'cancel'])->name('patient.lab-bookings.cancel');

    // Medicine Requests
    Route::get('/patient/medicine-requests',                         [MedicineRequestController::class, 'index'])->name('patient.medicine-requests.index');
    Route::get('/patient/medicine-requests/create',                  [MedicineRequestController::class, 'create'])->name('patient.medicine-requests.create');
    Route::post('/patient/medicine-requests',                        [MedicineRequestController::class, 'store'])->name('patient.medicine-requests.store');
    Route::patch('/patient/medicine-requests/{medicineRequest}/cancel', [MedicineRequestController::class, 'cancel'])->name('patient.medicine-requests.cancel');

    // Legacy / existing patient routes
    Route::get('/patient/nurse',        [NurseController::class, 'index'])->name('patient.nurse');
    Route::post('/patient/nurse',       [NurseController::class, 'store'])->name('patient.nurse.store');
    Route::get('/patient/wallet',       [WalletController::class, 'index'])->name('patient.wallet');
    Route::post('/patient/wallet/topup',[WalletController::class, 'topup'])->name('patient.wallet.topup');
    Route::get('/patient/records',      [RecordController::class, 'index'])->name('patient.records');
    Route::post('/patient/prescriptions/{prescription}/send-to-pharmacy', [RecordController::class, 'sendPrescription'])->name('patient.prescriptions.send-to-pharmacy');
    Route::get('/patient/ask',          [AskController::class, 'index'])->name('patient.ask');
    Route::post('/patient/ask',         [AskController::class, 'store'])->name('patient.ask.store');
    Route::get('/patient/profile',      [PatientProfileController::class, 'edit'])->name('patient.profile');
    Route::put('/patient/profile',      [PatientProfileController::class, 'update'])->name('patient.profile.update');
});

// ─── Doctor ──────────────────────────────────────────────
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->group(function () {
    Route::get('/dashboard',    [DoctorDashboardController::class, 'home'])->name('doctor.dashboard');
    Route::get('/appointments', [DoctorAppointmentController::class, 'index'])->name('doctor.appointments');
    Route::get('/appointments/{appointment}', [DoctorAppointmentController::class, 'show'])->name('doctor.appointments.show');
    Route::patch('/appointments/{appointment}/accept', [DoctorAppointmentController::class, 'accept'])->name('doctor.appointments.accept');
    Route::patch('/appointments/{appointment}/reject', [DoctorAppointmentController::class, 'reject'])->name('doctor.appointments.reject');
    Route::post('/appointments/{appointment}/notes',   [DoctorAppointmentController::class, 'storeNotes'])->name('doctor.appointments.notes');
    Route::post('/appointments/{appointment}/lab-orders', [DoctorAppointmentController::class, 'orderLab'])->name('doctor.appointments.lab-orders');
    Route::get('/consult/{appointment}',               [ConsultController::class, 'show'])->name('doctor.consult');
    Route::get('/prescriptions',                       [PrescriptionController::class, 'index'])->name('doctor.scripts');
    Route::post('/prescriptions',                      [PrescriptionController::class, 'store'])->name('doctor.scripts.store');
    Route::get('/earnings',                            [EarningsController::class, 'index'])->name('doctor.earnings');
});

// ─── Nurse ───────────────────────────────────────────────
Route::middleware(['auth', 'role:nurse'])->prefix('nurse')->group(function () {
    Route::get('/dashboard',              [NurseDashboardController::class, 'home'])->name('nurse.dashboard');
    Route::get('/jobs',                   [NurseJobController::class, 'index'])->name('nurse.jobs');
    Route::post('/jobs/{job}/accept',     [NurseJobController::class, 'accept'])->name('nurse.jobs.accept');
    Route::post('/jobs/{job}/complete',   [NurseJobController::class, 'complete'])->name('nurse.jobs.complete');
    Route::get('/map',                    [NurseMapController::class, 'index'])->name('nurse.map');
    Route::get('/earnings',               [NurseEarningsController::class, 'index'])->name('nurse.earnings');
});

// ─── Therapist ───────────────────────────────────────────
Route::middleware(['auth', 'role:therapist'])->prefix('therapist')->group(function () {
    Route::get('/dashboard',                          [TherapistDashboardController::class, 'index'])->name('therapist.dashboard');
    Route::get('/jobs',                               [TherapistJobController::class, 'index'])->name('therapist.jobs');
    Route::post('/jobs/{job}/accept',                 [TherapistJobController::class, 'accept'])->name('therapist.jobs.accept');
    Route::post('/jobs/{job}/complete',               [TherapistJobController::class, 'complete'])->name('therapist.jobs.complete');
    Route::get('/map',                                [TherapistMapController::class, 'index'])->name('therapist.map');
    Route::get('/earnings',                           [TherapistEarningsController::class, 'index'])->name('therapist.earnings');
});

// ─── Hospital Admin ──────────────────────────────────────
Route::middleware(['auth', 'role:hospital_admin'])->prefix('hospital')->group(function () {
    Route::get('/dashboard', [HospitalDashboardController::class, 'index'])->name('hospital.dashboard');
});

// ─── Lab Admin ───────────────────────────────────────────
Route::middleware(['auth', 'role:lab_admin'])->prefix('lab')->group(function () {
    Route::get('/dashboard', [LabDashboardController::class, 'home'])->name('lab.dashboard');
    Route::patch('/bookings/{booking}/accept',   [LabDashboardController::class, 'acceptBooking'])->name('lab.bookings.accept');
    Route::patch('/bookings/{booking}/reject',   [LabDashboardController::class, 'rejectBooking'])->name('lab.bookings.reject');
    Route::patch('/bookings/{booking}/complete', [LabDashboardController::class, 'completeBooking'])->name('lab.bookings.complete');
    Route::get('/tests',          [LabTestController::class, 'index'])->name('lab.tests');
    Route::get('/tests/{id}',     [LabTestController::class, 'show'])->name('lab.tests.show');
    Route::post('/tests/{id}/upload', [LabTestController::class, 'upload'])->name('lab.tests.upload');
});

// ─── Pharmacy Admin ──────────────────────────────────────
Route::middleware(['auth', 'role:pharmacy_admin'])->prefix('pharmacy')->group(function () {
    Route::get('/dashboard',  [PharmacyDashboardController::class, 'home'])->name('pharmacy.dashboard');
    Route::get('/orders',     [PharmacyOrderController::class, 'index'])->name('pharmacy.orders');
    Route::get('/medicines',  [PharmacyMedicineController::class, 'index'])->name('pharmacy.medicines');

    // Status transitions
    Route::patch('/requests/{medicineRequest}/accept',           [PharmacyDashboardController::class, 'acceptRequest'])->name('pharmacy.requests.accept');
    Route::patch('/requests/{medicineRequest}/reject',           [PharmacyDashboardController::class, 'rejectRequest'])->name('pharmacy.requests.reject');
    Route::patch('/requests/{medicineRequest}/processing',       [PharmacyDashboardController::class, 'markProcessing'])->name('pharmacy.requests.processing');
    Route::patch('/requests/{medicineRequest}/ready',            [PharmacyDashboardController::class, 'markReady'])->name('pharmacy.requests.ready');
    Route::patch('/requests/{medicineRequest}/out-for-delivery', [PharmacyDashboardController::class, 'markOutForDelivery'])->name('pharmacy.requests.out-for-delivery');
    Route::patch('/requests/{medicineRequest}/complete',         [PharmacyDashboardController::class, 'markCompleted'])->name('pharmacy.requests.complete');
    Route::patch('/requests/{medicineRequest}/deliver',          [PharmacyDashboardController::class, 'markCompleted'])->name('pharmacy.requests.deliver');

    Route::get('/prescriptions',                 [PharmacyPrescriptionController::class, 'index'])->name('pharmacy.scripts');
    Route::get('/prescriptions/{ref}',           [PharmacyPrescriptionController::class, 'show'])->name('pharmacy.scripts.show');
    Route::post('/prescriptions/{ref}/dispense', [PharmacyPrescriptionController::class, 'dispense'])->name('pharmacy.scripts.dispense');
    Route::get('/scan',                          [ScanController::class, 'index'])->name('pharmacy.scan');
    Route::post('/scan/lookup',                  [ScanController::class, 'lookup'])->name('pharmacy.scan.lookup');
});

// ─── System Admin ────────────────────────────────────────
Route::middleware(['auth', 'role:system_admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/users',     [AdminDashboardController::class, 'users'])->name('admin.users');
});

require __DIR__.'/auth.php';
