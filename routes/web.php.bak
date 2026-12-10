<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\EducationController;

Route::get('/', function () {
    return view('welcome');
});

// Peta Utama Kampus Tel-U (view.map)
Route::controller(MapController::class)->group(function () {
    Route::get('/map', 'index')->name('map.index');
    Route::get('/map/data', 'data')->name('map.data');
});

// PBI 4: Lapor Banjir & Titik Ikon "X" Merah
Route::get('/api/reports/points', [ReportController::class, 'getMapPoints'])->name('reports.points');
Route::post('/lapor-banjir', [ReportController::class, 'store'])->name('reports.store');

// PBI 12: Inventaris Bencana & Titik Ikon "BACKPACK"
Route::get('/api/inventories/points', [InventoryController::class, 'getMapPoints'])->name('inventories.points');
Route::prefix('inventaris')->name('inventories.')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    Route::post('/', [InventoryController::class, 'store'])->name('store');
    Route::patch('/items/{item}', [InventoryController::class, 'updateStock'])->name('items.update');
    Route::post('/{inventory}/pakai', [InventoryController::class, 'storeUsage'])->name('usage.store');
});

// PBI 13: Edukasi (Nomor Darurat, Penggunaan Atribut, Pertolongan Pertama)
Route::get('/edukasi', [EducationController::class, 'index'])->name('edukasi.index');