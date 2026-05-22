<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntrianController;

// Halaman Guest (Pendaftaran)
Route::get('/guest', [AntrianController::class, 'guestView'])->name('guest.view');
Route::post('/guest/daftar', [AntrianController::class, 'daftar'])->name('guest.daftar');

// Halaman Admin (Manajemen)
Route::get('/admin', [AntrianController::class, 'adminView'])->name('admin.view');
Route::post('/admin/panggil/{id}', [AntrianController::class, 'panggil'])->name('admin.panggil');
Route::post('/admin/terlewat/{id}', [AntrianController::class, 'terlewat'])->name('admin.terlewat');

// Halaman Papan Antrian (Display)
Route::get('/papan', [AntrianController::class, 'papanView'])->name('papan.view');

// Endpoint SSE (Server-Sent Events)
Route::get('/sse/antrian', [AntrianController::class, 'stream'])->name('sse.antrian');
// Redirect halaman utama ke halaman pendaftaran (guest)
Route::get('/', function () {
    return redirect('/guest');
});