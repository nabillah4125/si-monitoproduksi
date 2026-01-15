<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ProfileController,
    ProdukController,
    MesinController,
    ShiftController,
    DefectController,
    ProduksiController,
    ProduksiDetailController,
    DashboardController,
    UserController
};

Route::get('/', fn () => view('welcome'));


Route::middleware('auth')->group(function () {

    // ================= DASHBOARD =================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ================= PROFILE =================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | ================= PRODUK =================
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {
        Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
        Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
        Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
        Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
        Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    });

    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
        Route::get('/produk/{produk}', [ProdukController::class, 'show'])->name('produk.show');
    });

    /*
    |--------------------------------------------------------------------------
    | ================= MESIN =================
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {
        Route::get('/mesin/create', [MesinController::class, 'create'])->name('mesin.create');
        Route::post('/mesin', [MesinController::class, 'store'])->name('mesin.store');
        Route::get('/mesin/{mesin}/edit', [MesinController::class, 'edit'])->name('mesin.edit');
        Route::put('/mesin/{mesin}', [MesinController::class, 'update'])->name('mesin.update');
        Route::delete('/mesin/{mesin}', [MesinController::class, 'destroy'])->name('mesin.destroy');
    });

    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/mesin', [MesinController::class, 'index'])->name('mesin.index');
        Route::get('/mesin/{mesin}', [MesinController::class, 'show'])->name('mesin.show');
    });

    /*
    |--------------------------------------------------------------------------
    | ================= SHIFT =================
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {
        Route::get('/shift/create', [ShiftController::class, 'create'])->name('shift.create');
        Route::post('/shift', [ShiftController::class, 'store'])->name('shift.store');
        Route::get('/shift/{shift}/edit', [ShiftController::class, 'edit'])->name('shift.edit');
        Route::put('/shift/{shift}', [ShiftController::class, 'update'])->name('shift.update');
        Route::delete('/shift/{shift}', [ShiftController::class, 'destroy'])->name('shift.destroy');
    });

    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/shift', [ShiftController::class, 'index'])->name('shift.index');
        Route::get('/shift/{shift}', [ShiftController::class, 'show'])->name('shift.show');
    });

    /*
    |--------------------------------------------------------------------------
    | ================= DEFECT =================
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {
        Route::get('/defect/create', [DefectController::class, 'create'])->name('defect.create');
        Route::post('/defect', [DefectController::class, 'store'])->name('defect.store');
        Route::get('/defect/{defect}/edit', [DefectController::class, 'edit'])->name('defect.edit');
        Route::put('/defect/{defect}', [DefectController::class, 'update'])->name('defect.update');
        Route::delete('/defect/{defect}', [DefectController::class, 'destroy'])->name('defect.destroy');
    });

    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/defect', [DefectController::class, 'index'])->name('defect.index');
        Route::get('/defect/{defect}', [DefectController::class, 'show'])->name('defect.show');
    });

  /*
|--------------------------------------------------------------------------
| ================= PRODUKSI =================
|--------------------------------------------------------------------------
*/

/*
|-------------------------------------------------
| INDEX & SHOW
| produksi + qc
|-------------------------------------------------
*/
Route::middleware(['auth','role:produksi,qc'])->group(function () {

    Route::get('/produksi', [ProduksiController::class, 'index'])
        ->name('produksi.index');

    Route::get('/produksi/{produksi}', [ProduksiController::class, 'show'])
        ->name('produksi.show');
});

/*
|-------------------------------------------------
| CREATE, UPDATE, DELETE PRODUKSI
| produksi only
|-------------------------------------------------
*/
Route::middleware(['auth','role:produksi'])->group(function () {

    Route::get('/produksi/create', [ProduksiController::class, 'create'])
        ->name('produksi.create');

    Route::post('/produksi', [ProduksiController::class, 'store'])
        ->name('produksi.store');

    Route::get('/produksi/{produksi}/edit', [ProduksiController::class, 'edit'])
        ->name('produksi.edit');

    Route::put('/produksi/{produksi}', [ProduksiController::class, 'update'])
        ->name('produksi.update');

    Route::delete('/produksi/{produksi}', [ProduksiController::class, 'destroy'])
        ->name('produksi.destroy');
});

/*
|--------------------------------------------------------------------------
| ================= QC DEFECT DETAIL =================
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:qc'])->group(function () {

    Route::get('/produksi/{produksi}/defect/create', 
        [ProduksiDetailController::class, 'create'])
        ->name('produksi.detail.create');

    Route::post('/produksi/{produksi}/defect', 
        [ProduksiDetailController::class, 'store'])
        ->name('produksi.detail.store');

    Route::get('/produksi/defect/{detail}/edit', 
        [ProduksiDetailController::class, 'edit'])
        ->name('produksi.detail.edit');

    Route::put('/produksi/defect/{detail}', 
        [ProduksiDetailController::class, 'update'])
        ->name('produksi.detail.update');

    Route::delete('/produksi/defect/{detail}', 
        [ProduksiDetailController::class, 'destroy'])
        ->name('produksi.detail.destroy');
});
});

require __DIR__.'/auth.php';
