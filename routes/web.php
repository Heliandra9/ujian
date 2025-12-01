<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/', [BarangController::class, 'index']);
Route::put('/add', [BarangController::class, 'store'])->name('barang.store');
Route::put('/edit/{id}', [BarangController::class, 'update'])->name('barang.update');
Route::delete('/remove/{id}', [BarangController::class, 'delete'])->name('barang.delete');
