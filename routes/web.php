<?php

use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminRegistrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Route;

// Halaman utama -> ke login (login akan hantar ke dashboard jika sudah log masuk)
Route::get('/', fn () => redirect()->route('login'));

// ---------- Increment 1 - FR1: Log in / Log out ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');   // maksimum 5 cubaan seminit
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ---------- Kawasan Student ----------
Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        // Increment 2: dashboard dengan ringkasan pendaftaran
        Route::get('/dashboard', StudentDashboardController::class)->name('dashboard');

        // Increment 2: FR2 (create/store), FR4 (edit/update), FR3 (destroy) + senarai (index)
        Route::resource('registrations', RegistrationController::class)
            ->except(['show']);
    });

// ---------- Kawasan Admin ----------
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        // Increment 3 - FR5: senarai, butiran, approve, reject
        Route::get('/registrations', [AdminRegistrationController::class, 'index'])
            ->name('registrations.index');
        Route::get('/registrations/{registration}', [AdminRegistrationController::class, 'show'])
            ->name('registrations.show');
        Route::patch('/registrations/{registration}/approve', [AdminRegistrationController::class, 'approve'])
            ->name('registrations.approve');
        Route::patch('/registrations/{registration}/reject', [AdminRegistrationController::class, 'reject'])
            ->name('registrations.reject');

        // Increment 3 - FR6: sejarah pendaftaran
        Route::get('/history', [AdminRegistrationController::class, 'history'])
            ->name('history');

         // CR-03: laporan bulanan
        Route::get('/reports/monthly', AdminReportController::class)
            ->name('reports.monthly');
    });