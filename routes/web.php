<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DocumentController; // <-- Wajib dipanggil agar controller terbaca
use Illuminate\Support\Facades\Route;

// 1. Halaman Awal Welcome
Route::get('/', function () {
    return view('welcome');
});

// 2. Halaman Dashboard (Harus Login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Rute Fitur Utama Google Docs (Harus Login)
Route::middleware(['auth'])->group(function () {
    // Membuka halaman editor dokumen
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    
    // Fitur mengetik real-time (WebSocket)
    Route::post('/documents/{document}/live-update', [DocumentController::class, 'updateLive']);
    
    // Fitur menyimpan riwayat revisi teks
    Route::post('/documents/{document}/revision', [DocumentController::class, 'saveRevision'])->name('documents.revision.save');
    
    // Fitur mengembalikan dokumen ke versi lama
    Route::get('/revisions/{revision}/restore', [DocumentController::class, 'restoreRevision'])->name('revisions.restore');
});

// 4. Rute Edit Profile Bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';