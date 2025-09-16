<?php

use App\Http\Controllers\DriverController;
use App\Http\Controllers\PerjalananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('master');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/usermanagement/daftarpengguna', [UserController::class, 'index'])->name('usermanagement');
    Route::get('/usermanagement/aksespengguna', [UserController::class, 'akses'])->name('aksesmanagement');
    Route::resource('users', UserController::class);
    Route::resource('drivers', DriverController::class);
    Route::resource('perjalanans', PerjalananController::class);
    // Tambahkan baris ini di bawahnya
    Route::post('perjalanans/import', [PerjalananController::class, 'import'])->name('perjalanans.import');
});

require __DIR__.'/auth.php';
