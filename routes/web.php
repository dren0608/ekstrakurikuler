<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    // Show the login page directly on the root path for guests
    return view('auth.login');
});

// Authentication routes
Route::get('login', [\App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.store')->middleware('guest');
Route::post('logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin-only register
Route::middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('register', [\App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('register.form');
    Route::post('register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register.store');
});

// Dashboard
Route::get('dashboard', [\App\Http\Controllers\AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

// Example routes for ekskul selection
Route::middleware(['auth'])->group(function () {
    // Admin: manage ekskul, siswa, guru-assignments
    Route::middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin')->group(function () {
        Route::resource('ekskul', \App\Http\Controllers\EkskulController::class);
        Route::resource('siswa', \App\Http\Controllers\SiswaController::class);
        // Admin-only: manage assignments (create/store/destroy)
        Route::resource('guru-ekskul', \App\Http\Controllers\GuruEkskulController::class)->only(['create','store','destroy']);

        });

    // Allow any authenticated user to view the list of guru ekskul
    Route::get('guru-ekskul', [\App\Http\Controllers\GuruEkskulController::class, 'index'])->name('guru-ekskul.index');

    Route::resource('jadwal-ekskul', \App\Http\Controllers\JadwalEkskulController::class);
    Route::resource('nilai', \App\Http\Controllers\NilaiController::class)->only(['index','create','store','destroy']);
    // Printable nilai per ekskul (admin or guru)
    Route::get('nilai/ekskul/{ekskul}/print', [\App\Http\Controllers\NilaiController::class, 'printByEkskul'])->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin,guru,guru_ekskul')->name('nilai.print_ekskul');

    // Absensi and Pilihan: allow admin and guru roles (controllers enforce ownership checks)
    Route::resource('absensi', \App\Http\Controllers\AbsensiController::class)->only(['index','create','store','destroy']);

    Route::get('pilihans', [\App\Http\Controllers\PilihanController::class, 'index'])->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin,guru,guru_ekskul')->name('pilihans.index');
    Route::post('pilihans/{pilihan}/accept', [\App\Http\Controllers\PilihanController::class, 'accept'])->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin,guru,guru_ekskul')->name('pilihans.accept');
    Route::post('pilihans/{pilihan}/reject', [\App\Http\Controllers\PilihanController::class, 'reject'])->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin,guru,guru_ekskul')->name('pilihans.reject');

    // Export nilai per ekskul (CSV)
    Route::get('nilai/ekskul/{ekskul}/export', [\App\Http\Controllers\NilaiController::class, 'exportByEkskul'])->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin,guru,guru_ekskul')->name('nilai.export_ekskul');

    // JSON endpoint available to admin and guru_ekskul: accepted students for an ekskul (used by nilai.create and absensi.create)
    Route::get('ekskul/{ekskul}/siswas', [\App\Http\Controllers\AbsensiController::class, 'siswas'])
        ->middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':admin,guru,guru_ekskul'])
        ->name('ekskul.siswas');

    // Murid: pilih ekskul, profil, lihat nilai sendiri
    Route::middleware(\App\Http\Middleware\RoleMiddleware::class . ':murid')->group(function () {
        Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('siswa.profile');
        Route::get('nilai/saya', [\App\Http\Controllers\NilaiController::class, 'my'])->name('nilai.me');
        Route::get('nilai/saya/print', [\App\Http\Controllers\NilaiController::class, 'printMy'])->name('nilai.me.print');

        Route::post('pilih-ekskul/{ekskul}', [\App\Http\Controllers\PilihanController::class, 'store'])->name('pilih-ekskul.store');
        Route::delete('pilih-ekskul/{pilihan}', [\App\Http\Controllers\PilihanController::class, 'destroy'])->name('pilih-ekskul.destroy');
    });
});
