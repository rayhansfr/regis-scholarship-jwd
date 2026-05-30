<?php

/*
|--------------------------------------------------------------------------
| Program: Route Web Aplikasi Beasiswa
|--------------------------------------------------------------------------
| Deskripsi   : Mendefinisikan URL utama untuk pilihan beasiswa, daftar,
|               hasil pendaftaran, dan akses berkas upload.
| Initial     : Request HTTP masuk ke aplikasi Laravel.
| Final       : Request diarahkan ke controller atau redirect halaman awal.
| Author      : Rayhan Safar
| Versi/Tgl   : v1.0 / 2026-05-30
*/

use App\Http\Controllers\ScholarshipController;
use Illuminate\Support\Facades\Route;

// Redirect root URL ke halaman pilihan beasiswa.
Route::redirect('/', '/pilihan-beasiswa');

// Route untuk halaman pilihan beasiswa, form pendaftaran, penyimpanan data, dan hasil pendaftaran.
Route::get('/pilihan-beasiswa', [ScholarshipController::class, 'index'])->name('scholarships.index');
Route::get('/daftar', [ScholarshipController::class, 'create'])->name('scholarships.create');
Route::post('/daftar', [ScholarshipController::class, 'store'])->name('scholarships.store');
Route::get('/hasil', [ScholarshipController::class, 'results'])->name('scholarships.results');

// Route untuk menampilkan berkas upload dari storage public.
Route::get('/berkas/{filename}', [ScholarshipController::class, 'showDocument'])
    ->name('scholarships.documents.show')
    ->where('filename', '[A-Za-z0-9._-]+');
