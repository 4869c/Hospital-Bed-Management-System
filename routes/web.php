<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BedController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\StayController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
Route::get('/appointments/{id}', [AppointmentController::class, 'show'])->name('appointments.show');

Route::get('/beds', [BedController::class, 'index'])->name('beds.index');
Route::get('/beds/{id}', [BedController::class, 'show'])->name('beds.show');

Route::get('/stay', [StayController::class, 'index'])->name('stays.index');
Route::get('/stay/{id}', [StayController::class, 'show'])->name('stays.show');

Route::get('/patient', [PatientController::class, 'index'])->name('patients.index');
Route::get('/patient/{id}', [PatientController::class, 'show'])->name('patients.show');
