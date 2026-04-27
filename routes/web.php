<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\KartuKeluargaController;
use App\Http\Controllers\PendudukController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', fn() => redirect()->route('login'));

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', fn() => Inertia::render('Dashboard'))
        ->name('dashboard');

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    Route::middleware('role:admin,petugas')->group(function () {

        Route::prefix('kartu-keluarga')->name('kartu-keluarga.')->group(function () {
            Route::get('/', [KartuKeluargaController::class, 'index'])->name('index');
            Route::get('/create', [KartuKeluargaController::class, 'create'])->name('create');
            Route::post('/', [KartuKeluargaController::class, 'store'])->name('store');
            Route::get('/{kartuKeluarga}', [KartuKeluargaController::class, 'show'])->name('show');
            Route::get('/{kartuKeluarga}/edit', [KartuKeluargaController::class, 'edit'])->name('edit');
            Route::put('/{kartuKeluarga}', [KartuKeluargaController::class, 'update'])->name('update');
            Route::delete('/{kartuKeluarga}', [KartuKeluargaController::class, 'destroy'])->name('destroy');
        });

        // Penduduk
        Route::prefix('penduduk')->name('penduduk.')->group(function () {
            Route::get('/', [PendudukController::class, 'index'])->name('index');
            Route::get('/create', [PendudukController::class, 'create'])->name('create');
            Route::post('/', [PendudukController::class, 'store'])->name('store');
            Route::get('/{penduduk}', [PendudukController::class, 'show'])->name('show');
            Route::get('/{penduduk}/edit', [PendudukController::class, 'edit'])->name('edit');
            Route::put('/{penduduk}', [PendudukController::class, 'update'])->name('update');
            Route::delete('/{penduduk}', [PendudukController::class, 'destroy'])->name('destroy');
        });
    });

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('users', UserController::class);
        });
});

require __DIR__ . '/auth.php';
