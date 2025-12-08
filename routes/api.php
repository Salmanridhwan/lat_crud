<?php
use App\Http\Controllers\Api\MahasiswaController; 
  
Route::apiResource('mahasiswa', MahasiswaController::class); 
  
//atau secara manual satu persatu di buat seperti di bawah ini: 
  
//Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
//Route::get('/mahasiswa/{id}', [MahasiswaController::class, 'show']);
//Route::post('/mahasiswa', [MahasiswaController::class, 'store']);
//Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update']);
//Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy']); 