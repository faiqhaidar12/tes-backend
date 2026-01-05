<?php

use App\Http\Controllers\AdminTokoController;
use App\Http\Controllers\DiskonController;
use App\Http\Controllers\KartuStokController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\OjolController;
use App\Http\Controllers\PajakController;
use Illuminate\Support\Facades\Route;

Route::get('/mutasi-kas', [KasController::class, 'mutasiKas']);
Route::get('/mutasi-kas-db', [KasController::class, 'mutasiKasDB']);
Route::get('/mutasi-stok', [KartuStokController::class, 'mutasiStok']);

Route::post('/hitung-pajak', [PajakController::class, 'hitung']);
Route::post('/diskon-bertingkat', [DiskonController::class, 'hitungDsikon']);
Route::post('/share-ojol', [OjolController::class, 'hitungOjol']);
