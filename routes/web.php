<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PersewaanController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('admin.login');
});

Route::get('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/login', [AdminAuthController::class, 'prosesLogin']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout']);


Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth:admin');

/*
|--------------------------------------------------------------------------
| KATEGORI
|--------------------------------------------------------------------------
*/
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/kategori', [KategoriController::class, 'index']);
    Route::get('/admin/kategori/create', [KategoriController::class, 'create']);
    Route::post('/admin/kategori', [KategoriController::class, 'store']);
    Route::get('/admin/kategori/{id}/edit', [KategoriController::class, 'edit']);
    Route::put('/admin/kategori/{id}', [KategoriController::class, 'update']);
    Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| BARANG
|--------------------------------------------------------------------------
*/
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/barang', [BarangController::class, 'index']);
    Route::get('/admin/barang/create', [BarangController::class, 'create']);
    Route::post('/admin/barang', [BarangController::class, 'store']);
    Route::get('/admin/barang/{id}/edit', [BarangController::class, 'edit']);
    Route::put('/admin/barang/{id}', [BarangController::class, 'update']);
    Route::delete('/admin/barang/{id}', [BarangController::class, 'destroy']);
    Route::post('/admin/barang/{id}/repair', [BarangController::class, 'repair']);
});

/*
|--------------------------------------------------------------------------
| PERSEWAAN
|--------------------------------------------------------------------------
*/
Route::middleware('auth:admin')->group(function () {

    // ================= LIST AKTIF =================
    Route::get('/admin/persewaan', [PersewaanController::class, 'index']);

    // ================= STEP CREATE =================
    Route::get('/admin/persewaan/create', [PersewaanController::class, 'stepBarang']);
    Route::post('/admin/persewaan/step-barang', [PersewaanController::class, 'saveStepBarang']);

    Route::get('/admin/persewaan/step-penyewa', [PersewaanController::class, 'stepPenyewa']);
    Route::post('/admin/persewaan/step-penyewa', [PersewaanController::class, 'saveStepPenyewa']);

    Route::get('/admin/persewaan/step-pembayaran', [PersewaanController::class, 'stepPembayaran']);
    Route::post('/admin/persewaan/finish', [PersewaanController::class, 'finish']);

    // ================= RIWAYAT (🔥 HARUS DI ATAS {id}) =================
    Route::get('/admin/persewaan/riwayat', [PersewaanController::class, 'riwayat']);

    Route::get(
        '/admin/persewaan/riwayat/print',
        [PersewaanController::class, 'printRiwayat']
    )->name('riwayat.print');

    Route::get(
        '/admin/persewaan/riwayat/{id}',
        [PersewaanController::class, 'detailRiwayat']
    );

    // ================= DETAIL =================
    Route::get('/admin/persewaan/{id}', [PersewaanController::class, 'show']);
    Route::post('/admin/persewaan/{id}/kembali', [PersewaanController::class, 'kembalikan']);

    // ================= UPLOAD BUKTI =================
    Route::post(
        '/admin/persewaan/{id}/upload-bukti',
        [PersewaanController::class, 'uploadBukti']
    );
});
