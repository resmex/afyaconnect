<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Patient\DashboardController;
use App\Http\Controllers\Patient\NearbyController;
use App\Http\Controllers\Patient\AppointmentController;
use App\Http\Controllers\Patient\NurseController;
use App\Http\Controllers\Patient\WalletController;
use App\Http\Controllers\Patient\RecordController;
use App\Http\Controllers\Patient\AskController;
use App\Http\Controllers\Patient\ProfileController;

use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Doctor\AppointmentController as DoctorAppointmentController;
use App\Http\Controllers\Doctor\ConsultController;
use App\Http\Controllers\Doctor\PrescriptionController;
use App\Http\Controllers\Doctor\EarningsController;

use App\Http\Controllers\Nurse\DashboardController as NurseDashboardController;
use App\Http\Controllers\Nurse\JobController as NurseJobController;
use App\Http\Controllers\Nurse\MapController as NurseMapController;
use App\Http\Controllers\Nurse\EarningsController as NurseEarningsController;

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Patient routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'home'])
        ->name('dashboard');

    Route::get('/nearby', [NearbyController::class, 'index'])
        ->name('patient.nearby');

    Route::get('/nearby/{slug}', [NearbyController::class, 'show'])
        ->name('patient.facility.show');

    Route::get('/visits', [AppointmentController::class, 'index'])
        ->name('patient.appointments');

    Route::post('/visits', [AppointmentController::class, 'store'])
        ->name('patient.appointments.store');

    Route::get('/nurse', [NurseController::class, 'index'])
        ->name('patient.nurse');

    Route::post('/nurse', [NurseController::class, 'store'])
        ->name('patient.nurse.store');

    Route::get('/wallet', [WalletController::class, 'index'])
        ->name('patient.wallet');

    Route::post('/wallet/topup', [WalletController::class, 'topup'])
        ->name('patient.wallet.topup');

    Route::get('/records', [RecordController::class, 'index'])
        ->name('patient.records');

    Route::get('/ask', [AskController::class, 'index'])
        ->name('patient.ask');

    Route::post('/ask', [AskController::class, 'store'])
        ->name('patient.ask.store');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('patient.profile');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('patient.profile.update');
});

/*
|--------------------------------------------------------------------------
| Doctor routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('doctor')->group(function () {

    Route::get('/dashboard', [DoctorDashboardController::class, 'home'])
        ->name('doctor.home');

    Route::get('/visits', [DoctorAppointmentController::class, 'index'])
        ->name('doctor.appointments');

    Route::get('/consult', [ConsultController::class, 'show'])
        ->name('doctor.consult');

    Route::get('/scripts', [PrescriptionController::class, 'index'])
        ->name('doctor.scripts');

    Route::post('/scripts', [PrescriptionController::class, 'store'])
        ->name('doctor.scripts.store');

    Route::get('/earnings', [EarningsController::class, 'index'])
        ->name('doctor.earnings');
});

/*
|--------------------------------------------------------------------------
| Nurse routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('nurse')->group(function () {

    Route::get('/dashboard', [NurseDashboardController::class, 'home'])
        ->name('nurse.home');

    Route::get('/jobs', [NurseJobController::class, 'index'])
        ->name('nurse.jobs');

    Route::get('/map', [NurseMapController::class, 'index'])
        ->name('nurse.map');

    Route::get('/earnings', [NurseEarningsController::class, 'index'])
        ->name('nurse.earnings');
});

require __DIR__.'/auth.php';
