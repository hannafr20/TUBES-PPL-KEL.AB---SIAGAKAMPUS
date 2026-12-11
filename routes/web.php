<?php

use App\Http\Controllers\EducationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// PBI 3: Manajemen Akun & Hak Akses (khusus admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
});

// PBI 4: Interface Lapor Banjir (User/Mahasiswa, Dosen, Admin)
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

require __DIR__.'/auth.php';