<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmergencyContactController;

Route::get('/', function () {
    return view('welcome');
});

// PBI 4: Interface Lapor Banjir (User/Mahasiswa, Dosen, Admin)
// Catatan: kalau sistem login belum dipasang di local, hapus sementara ->middleware('auth')-nya
Route::middleware('auth')->group(function () {
    Route::get('/lapor-banjir', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/lapor-banjir', [ReportController::class, 'store'])->name('reports.store');
});

// PBI 12: Interface Inventaris Bencana (Tanpa view.map)
Route::prefix('inventaris')->name('inventories.')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    Route::post('/', [InventoryController::class, 'store'])->name('store');
    Route::patch('/items/{item}', [InventoryController::class, 'updateStock'])->name('items.update');
    Route::post('/{inventory}/pakai', [InventoryController::class, 'storeUsage'])->name('usage.store');
});

// PBI 13: Interface Edukasi (User, Admin, dan Dosen)
Route::get('/edukasi', [EducationController::class, 'index'])->name('edukasi.index');


// PBI 1: Manajemen Profil Pengguna
Route::middleware('auth')->prefix('profil')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'show'])->name('show');
    Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
    Route::patch('/', [ProfileController::class, 'update'])->name('update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
    Route::post('/foto', [ProfileController::class, 'updatePhoto'])->name('photo.update');
    Route::delete('/foto', [ProfileController::class, 'destroyPhoto'])->name('photo.destroy');
    Route::post('/kontak-darurat', [EmergencyContactController::class, 'store'])->name('contacts.store');
    Route::put('/kontak-darurat/{contact}', [EmergencyContactController::class, 'update'])->name('contacts.update');
    Route::delete('/kontak-darurat/{contact}', [EmergencyContactController::class, 'destroy'])->name('contacts.destroy');
});