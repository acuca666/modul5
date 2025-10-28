<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\daftarTamu;


Route::get('/form', [MahasiswaController::class, 'form']);
Route::post('/simpan', [MahasiswaController::class, 'simpan']);
Route::get('/daftar-mahasiswa', [MahasiswaController::class, 'daftar']);

Route::get('/formtamu', [daftarTamu::class, 'formtamu']);
Route::post('/simpantamu', [daftarTamu::class, 'simpantamu']);
Route::get('/daftartamu', [daftarTamu::class, 'daftartamu']);