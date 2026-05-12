<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PustakakuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/data_buku', [PustakakuController::class, 'databuku']);
Route::get('/tambah', [PustakakuController::class, 'create']);
Route::post('/tambah', [PustakakuController::class, 'store']);
Route::get('/ubah_buku/{id}', [PustakakuController::class, 'edit']);
Route::put('/ubah_buku/{id}', [PustakakuController::class, 'update']);
Route::get('/aktivitas', [PustakakuController::class, 'aktivitasbuku']);
Route::get('/cetak_laporan', [PustakakuController::class, 'cetaklaporan']);
Route::delete('/delete-buku/{id}', [PustakakuController::class, 'destroy']);
Route::get('/detail_buku/{id}', [PustakakuController::class, 'show']);

Route::get('/beranda', [PustakakuController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('beranda');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
