<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AreaParkirController,
    KendaraanController,
    ProfileController,
    TarifController,
    TransaksiController,
    UserManagementController,
    RekapController,
    LogAktivitasController
};


Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->get('/dashboard', function () {
    $role = Auth::user()->role;

    return match ($role) {
        'owner' => redirect()->route('dashboard.owner'),
        'admin' => redirect()->route('dashboard.admin'),
        'petugas' => redirect()->route('dashboard.petugas'),
        default => redirect('/'),
    };
})->name('dashboard');


Route::middleware('auth')->group(function () {

    
    Route::view('/dashboard/admin', 'dashboard.admin')->name('dashboard.admin');
    Route::view('/dashboard/petugas', 'dashboard.petugas')->name('dashboard.petugas');
    Route::view('/dashboard/owner', 'dashboard.owner')->name('dashboard.owner');

    
    Route::prefix('admin')->name('admin.')->group(function () {

        // LOG AKTIVITAS
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
            ->name('log.index');

        // KENDARAAN
        Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('kendaraan.index');
        Route::get('/kendaraan/create', [KendaraanController::class, 'create'])->name('kendaraan.create');
        Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');
        Route::get('/kendaraan/{kendaraan}/edit', [KendaraanController::class, 'edit'])->name('kendaraan.edit');
        Route::put('/kendaraan/{kendaraan}', [KendaraanController::class, 'update'])->name('kendaraan.update');
        Route::delete('/kendaraan/{kendaraan}', [KendaraanController::class, 'destroy'])->name('kendaraan.destroy');

        // AREA PARKIR
        Route::get('/area', [AreaParkirController::class, 'index'])->name('area.index');
        Route::get('/area/create', [AreaParkirController::class, 'create'])->name('area.create');
        Route::post('/area', [AreaParkirController::class, 'store'])->name('area.store');
        Route::get('/area/{area}/edit', [AreaParkirController::class, 'edit'])->name('area.edit');
        Route::put('/area/{area}', [AreaParkirController::class, 'update'])->name('area.update');
        Route::delete('/area/{area}', [AreaParkirController::class, 'destroy'])->name('area.destroy');

        // TARIF
        Route::get('/tarif', [TarifController::class, 'index'])->name('tarif.index');
        Route::get('/tarif/create', [TarifController::class, 'create'])->name('tarif.create');
        Route::post('/tarif', [TarifController::class, 'store'])->name('tarif.store');
        Route::get('/tarif/{tarif}/edit', [TarifController::class, 'edit'])->name('tarif.edit');
        Route::put('/tarif/{tarif}', [TarifController::class, 'update'])->name('tarif.update');
        Route::delete('/tarif/{tarif}', [TarifController::class, 'destroy'])->name('tarif.destroy');

        // USER MANAGEMENT
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });

    Route::prefix('petugas')->name('petugas.')->group(function () {
        // TRANSAKSI
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::post('/transaksi/masuk', [TransaksiController::class, 'masuk'])->name('transaksi.masuk');
        Route::post('/transaksi/keluar/{id}', [TransaksiController::class, 'keluar'])->name('transaksi.keluar');
        Route::get('/transaksi/struk/{id}', [TransaksiController::class, 'struk'])->name('transaksi.struk');
    });

    
    Route::prefix('owner')->name('owner.')->group(function () {
        Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
    });

    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
