<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

Route::controller(BukuController::class)->group(function () {
    Route::get('/', 'index')->name('dashboard');          // Menampilkan daftar buku
    Route::post('/store', 'store')->name('store');         // Menambah buku
    Route::put('/update/{id}', 'update')->name('update');  // Mengupdate buku
    Route::delete('/destroy/{id}', 'destroy')->name('destroy'); // Menghapus buku
    Route::get('/export', 'export')->name('export');
});
