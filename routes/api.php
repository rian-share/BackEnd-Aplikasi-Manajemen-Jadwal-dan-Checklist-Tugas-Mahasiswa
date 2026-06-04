<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\JadwalController;

Route::post('/registrasi', [UserController::class, 'registrasi']);
Route::post('/login', [UserController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//  SEKARANG SUDAH BENAR
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/tugas', [TugasController::class, 'getTugas']);
    Route::post('/tugas/tambah', [TugasController::class, 'addTugas']);
    Route::put('/tugas/update/{id}', [TugasController::class, 'updateTugas']);
    Route::delete('/tugas/delete/{id}', [TugasController::class, 'hapusTugas']);
    Route::get('/jadwal', [JadwalController::class, 'getJadwal']);
    Route::post('/jadwal/tambah', [JadwalController::class, 'addJadwal']);
    Route::put('/jadwal/update/{id}', [JadwalController::class, 'updateJadwal']);
    Route::delete('/jadwal/delete/{id}', [JadwalController::class, 'hapusJadwal']);
});
