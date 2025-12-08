<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\NilaiWebController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user && $user->role === 'admin') {
        return redirect('/admin');
    }

    if ($user && $user->role === 'mahasiswa') {
        return redirect('/mahasiswa/dashboard');
    }

    if ($user && $user->role === 'dosen') {
        return redirect('/dosen/dashboard');
    }
    return redirect('/mahasiswa');
})->middleware('auth');


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    });
    
    Route::get('/input_mhs', [MahasiswaController::class, 'input']);
    Route::post('/simpan_mhs', [MahasiswaController::class, 'simpan']);
    Route::get('/edit_mhs/{NIM}', [MahasiswaController::class, 'edit']);
    Route::post('/update_mhs/{NIM}', [MahasiswaController::class, 'update']);
    Route::get('/hapus_mhs/{NIM}', [MahasiswaController::class, 'hapus']);


    Route::get('/prodi', [ProdiController::class, 'index']);
    Route::get('/input_prodi', [ProdiController::class, 'input']);
    Route::post('/simpan_prodi', [ProdiController::class, 'simpan']);
    Route::get('/edit_prodi/{id}', [ProdiController::class, 'edit']);
    Route::post('/update_prodi/{id}', [ProdiController::class, 'update']);
    Route::get('/hapus_prodi/{id}', [ProdiController::class, 'hapus']);

    Route::get('/dosen', [DosenController::class, 'index']);
    Route::get('/input_dsn', [DosenController::class, 'input']);
    Route::post('/simpan_dsn', [DosenController::class, 'simpan']);
    Route::get('/edit_dsn/{NIP}', [DosenController::class, 'edit']);
    Route::post('/update_dsn/{NIP}', [DosenController::class, 'update']);
    Route::get('/hapus_dsn/{NIP}', [DosenController::class, 'hapus']);


    
    Route::get('/input_matakuliah', [MataKuliahController::class, 'input']);
    Route::post('/simpan_matakuliah', [MataKuliahController::class, 'simpan']);
    Route::get('/edit_matakuliah/{id}', [MataKuliahController::class, 'edit']);
    Route::post('/update_matakuliah/{id}', [MataKuliahController::class, 'update']);
    Route::get('/hapus_matakuliah/{id}', [MataKuliahController::class, 'hapus']);


    
});

Route::middleware(['auth', 'role:admin-dosen-mahasiswa'])->group(function () {
    Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
});

Route::middleware(['auth', 'role:admin-dosen'])->group(function () {
    Route::get('/matakuliah', [MataKuliahController::class, 'index']);
});

Route::middleware(['auth', 'role:admin-dosen-mahasiswa'])->group(function () {
    Route::get('/nilai', [NilaiController::class, 'index']);
});

Route::middleware(['auth', 'role:admin-dosen'])->group(function () {
    Route::get('/input_nilai', [NilaiController::class, 'input']);
    Route::post('/simpan_nilai', [NilaiController::class, 'simpan']);
    Route::get('/edit_nilai/{id}', [NilaiController::class, 'edit']);
    Route::post('/update_nilai/{id}', [NilaiController::class, 'update']);
    Route::get('/hapus_nilai/{id}', [NilaiController::class, 'hapus']);
});

// Nilai API Routes (accessible by admin only)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/nilai-api', [NilaiWebController::class, 'index'])->name('nilai-api.index');
    Route::get('/nilai-api/input', [NilaiWebController::class, 'create'])->name('nilai-api.create');
    Route::post('/nilai-api/simpan', [NilaiWebController::class, 'store'])->name('nilai-api.store');
    Route::get('/nilai-api/{id}/edit', [NilaiWebController::class, 'edit'])->name('nilai-api.edit');
    Route::put('/nilai-api/{id}', [NilaiWebController::class, 'update'])->name('nilai-api.update');
    Route::delete('/nilai-api/{id}', [NilaiWebController::class, 'destroy'])->name('nilai-api.destroy');
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/mahasiswa/dashboard', function () {
        return view('mahasiswa.dashboard');
    });
});

Route::middleware(['auth', 'role:dosen'])->group(function () {
    Route::get('/dosen/dashboard', function () {
        return view('dosen.dashboard');
    });
});

Route::get('/', function () {
    return redirect('/mahasiswa');
});
