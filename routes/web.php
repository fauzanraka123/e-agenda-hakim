<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Root redirect
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }
        if (auth()->user()->hasRole('user')) {
            return redirect()->route('user.dashboard');
        }
        return redirect()->route('hakim.dashboard');
    }
    return redirect()->route('login');
});

// Auth routes (Breeze)
require __DIR__ . '/auth.php';

Route::get('/user/dashboard', function () {
    return view('user.dashboard');
})->middleware(['auth', 'role:user'])->name('user.dashboard');

// ─────────────────────────────────────────────
// ADMIN / PANITERA ROUTES
// ─────────────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
            ->name('dashboard');

        // Data Perkara
        Route::resource('perkara', \App\Http\Controllers\Admin\PerkaraController::class)
            ->parameters(['perkara' => 'id'])
            ->names([
                'index'   => 'perkara.index',
                'create'  => 'perkara.create',
                'store'   => 'perkara.store',
                'show'    => 'perkara.show',
                'edit'    => 'perkara.edit',
                'update'  => 'perkara.update',
                'destroy' => 'perkara.destroy',
            ]);

        // Data Hakim
        Route::resource('hakim', \App\Http\Controllers\Admin\HakimController::class)
            ->parameters(['hakim' => 'id'])
            ->names([
                'index'   => 'hakim.index',
                'create'  => 'hakim.create',
                'store'   => 'hakim.store',
                'show'    => 'hakim.show',
                'edit'    => 'hakim.edit',
                'update'  => 'hakim.update',
                'destroy' => 'hakim.destroy',
            ]);

        // Toggle status hakim (aktif ↔ nonaktif)
        Route::patch('hakim/{id}/status', [\App\Http\Controllers\Admin\HakimController::class, 'changeStatus'])
            ->name('hakim.changeStatus');

        // Perhitungan Prioritas (Forward Chaining + SAW)
        Route::get('/perhitungan', [\App\Http\Controllers\Admin\PerhitunganController::class, 'index'])
            ->name('perhitungan.index');
        Route::post('/perhitungan/proses', [\App\Http\Controllers\Admin\PerhitunganController::class, 'proses'])
            ->name('perhitungan.proses');

        // Jadwal Sidang (resource)
        Route::resource('jadwal', \App\Http\Controllers\Admin\JadwalController::class)
            ->parameters(['jadwal' => 'id'])
            ->names([
                'index'   => 'jadwal.index',
                'create'  => 'jadwal.create',
                'store'   => 'jadwal.store',
                'show'    => 'jadwal.show',
                'edit'    => 'jadwal.edit',
                'update'  => 'jadwal.update',
                'destroy' => 'jadwal.destroy',
            ]);

        // Laporan
        Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])
            ->name('laporan.index');
        Route::get('/laporan/pdf', [\App\Http\Controllers\Admin\LaporanController::class, 'downloadPdf'])
            ->name('laporan.pdf');
    });

// ─────────────────────────────────────────────
// HAKIM ROUTES
// ─────────────────────────────────────────────
Route::prefix('hakim')
    ->name('hakim.')
    ->middleware(['auth', 'hakim'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Hakim\DashboardController::class, 'index'])
            ->name('dashboard');

        // Agenda Sidang
        Route::get('/agenda', [\App\Http\Controllers\Hakim\AgendaController::class, 'index'])
            ->name('agenda.index');
        Route::get('/agenda/{id}', [\App\Http\Controllers\Hakim\AgendaController::class, 'show'])
            ->name('agenda.show');
        Route::patch('/agenda/{id}/status', [\App\Http\Controllers\Hakim\AgendaController::class, 'updateStatus'])
            ->name('agenda.updateStatus');
    });
