<?php
use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\NilaiController;
use App\Http\Controllers\Api\MataKuliahController;

// Resource route untuk mahasiswa (gunakan NIM sebagai parameter)
Route::apiResource('mahasiswa', MahasiswaController::class);

// Resource route untuk nilai
Route::apiResource('nilai', NilaiController::class);

// Resource route untuk matakuliah
Route::apiResource('matakuliah', MataKuliahController::class);

//atau secara manual satu persatu di buat seperti di bawah ini: 

// Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
// Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'show']);
// Route::post('/mahasiswa', [MahasiswaController::class, 'store']);
// Route::put('/mahasiswa/{nim}', [MahasiswaController::class, 'update']);
// Route::delete('/mahasiswa/{nim}', [MahasiswaController::class, 'destroy']); 