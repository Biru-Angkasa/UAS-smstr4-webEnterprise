<?php

use App\Http\Controllers\PatientController;
use App\Http\Controllers\PolyclinicController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('pasien', PatientController::class)
        ->parameters(['pasien' => 'patient'])
        ->names('patients');
    Route::resource('klinik', PolyclinicController::class)
        ->parameters(['klinik' => 'polyclinic'])
        ->names('polyclinics');
    Route::resource('pendaftaran', RegistrationController::class)
        ->parameters(['pendaftaran' => 'registration'])
        ->names('registrations');
});

require __DIR__ . '/auth.php';
