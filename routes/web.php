<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\ProgramStudiController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/praktikum-auth.php';

// Menggunakan Named Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/mahasiswa', [DashboardController::class, 'students'])->name('mahasiswa.index');
Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
Route::get('/mahasiswa/{mahasiswa}', [DashboardController::class, 'student'])->name('mahasiswa.show');
Route::get('/kelas', [DashboardController::class, 'classes'])->name('kelas.index');
Route::get('/laporan/mahasiswa', [DashboardController::class, 'studentReport'])->name('laporan.mahasiswa');
Route::get('/program-studi', [ProgramStudiController::class, 'index'])->name('prodi');
Route::get('/kontak', [HomeController::class, 'contact'])->name('kontak');
Route::get('/form-pendaftaran', function () {
    return view('pendaftaran-kegiatan');
});

// CRUD Mata Kuliah dengan Group Prefix Admin (Tugas 3)
Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('mata-kuliah', MataKuliahController::class);
    });
