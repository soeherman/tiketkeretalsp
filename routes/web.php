<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\PesanController;

Route::get('/', [TiketController::class, 'index']);
Route::get('/pesan/{id}', [TiketController::class, 'pesan']);
Route::post('/pesan',[PesanController::class, 'pesan']);
Route::post('/cetaktiket', [PesanController::class, 'pengecekan']);
Route::get('/cetaktiket/{id}', [PesanController::class, 'cetaktiket']);

Route::get('/cektiket', function () {
    return view('cektiket');
});

Route::get('c2', function () {
    return view('c2');
});