<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN DEPAN
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
});

// 2. DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. PROFILE USER (Bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========================================================================
//  APLIKASI CHECKLIST SARPRAS ROUTES
// =========================================================================

Route::middleware(['auth', 'verified'])->group(function () {

    // --- A. ALUR CHECKLIST (PEGAWAI LAPANGAN) ---
    
    Route::get('/checklist/scan', function () {
        return view('checklist.scan');
    })->name('checklist.scan');

    Route::get('/checklist/menu', function () {
        return view('checklist.menu');
    })->name('checklist.menu');

    Route::get('/checklist/frequency', function () {
        $sarprasType = request()->query('sarpras_type'); 
        return view('checklist.frequency', compact('sarprasType'));
    })->name('checklist.frequency');

    Route::get('/checklist/form', function () {
        return view('checklist.form'); 
    })->name('checklist.form');

    Route::post('/checklist/store_simulasi', function () {
        return redirect()->route('dashboard')->with('success', 'Data Checklist berhasil disimpan ke Database!');
    })->name('checklist.store_simulasi');


    // --- B. ALUR LAPORAN (SEMUA USER) ---
    
    Route::get('/laporan', function () {
        return view('laporan.index');
    })->name('laporan.index');

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/bulanan', function () { return view('laporan.bulanan'); })->name('bulanan');
        Route::get('/semester', function () { return view('laporan.semester'); })->name('semester');
        Route::get('/tahunan', function () { return view('laporan.tahunan'); })->name('tahunan');
        Route::get('/rusak', function () { return view('laporan.rusak'); })->name('rusak');
        Route::get('/bagus', function () { return view('laporan.bagus'); })->name('bagus');
    });


    // --- C. MASTER DATA (KHUSUS SUPERVISOR - FRONTEND ONLY) ---
    // Kita buat rute ini mengarah langsung ke View tanpa Controller
    
    Route::get('/sarpras', function () {
        return view('sarpras.index'); // Pastikan file view ini dibuat
    })->name('sarpras.index');

    Route::get('/sarpras/create', function () {
        return view('sarpras.create'); // Pastikan file view ini dibuat
    })->name('sarpras.create');
    
    // Simulasi Simpan Aset (Redirect saja)
    Route::post('/sarpras', function () {
        return redirect()->route('sarpras.index')->with('success', 'Simulasi: Aset Baru Berhasil Ditambahkan!');
    })->name('sarpras.store');

});

require __DIR__.'/auth.php';