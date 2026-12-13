<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\SpecialtyController;
use App\Http\Controllers\Patient\AppointmentController as PatientAppointmentController;

// Halaman utama
Route::get('/', function (Request $request) {
    $user = $request->user();

    if (!$user) {
        return redirect()->route('login');
    }

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'patient' => redirect()->route('patient.dashboard'),
        default => abort(403),
    };
});

// Halaman autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.store');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Halaman pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Khusus Admin
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            Route::get('/dashboard', [
                DashboardController::class,
                'admin'
            ])->name('dashboard');

            // CRUD spesialisasi
            Route::resource('specialties', SpecialtyController::class)
                ->except(['show']);

            // CRUD dokter
            Route::resource('doctors', DoctorController::class)
                ->except(['show']);

            // CRUD jadwal praktik
            Route::resource('schedules', ScheduleController::class)
                ->except(['show']);
        });

    // Khusus Pasien
    Route::prefix('patient')
        ->name('patient.')
        ->middleware('role:patient')
        ->group(function () {

            // Dashboard Pasien
            Route::get('/dashboard', [
                DashboardController::class,
                'patient'
            ])->name('dashboard');

            // Daftar jadwal yang tersedia
            Route::get('/schedules', [
                PatientAppointmentController::class,
                'schedules'
            ])->name('schedules.index');

            // Formulir booking
            Route::get('/schedules/{schedule}/book', [
                PatientAppointmentController::class,
                'create'
            ])->name('schedules.book');

            // Memproses booking
            Route::post('/schedules/{schedule}/book', [
                PatientAppointmentController::class,
                'store'
            ])->name('schedules.store');

            // Riwayat booking
            Route::get('/appointments', [
                PatientAppointmentController::class,
                'history'
            ])->name('appointments.index');
        });
});
