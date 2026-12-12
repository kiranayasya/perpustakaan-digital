<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\LogAksesBuku;

Route::get('/', function () {
    return redirect('/home');
});

// Bab 4 - Route dasar
Route::get('/tentang-sistem', function () {
    return "Sistem Manajemen Buku Perpustakaan - Capstone Project 1";
});

// Bab 5 - Kirim data ke view
Route::get('/profil', function () {
    $nama = "Kirana Yasya Rayya Raharja";
    $jurusan = "S1 Informatika";

    return view('profil', compact('nama', 'jurusan'));
});

// Bab 7 - Route ke controller
Route::get('/home', [HomeController::class, 'index']);

// Bab 9-19 - Route buku: wajib login (auth), dicatat log, lalu dibatasi per role
Route::middleware(['auth', LogAksesBuku::class])->group(function () {

    // Lihat daftar & download cover: semua role
    Route::get('/buku', [BukuController::class, 'index'])
        ->name('buku.index')
        ->middleware('role:admin,petugas,anggota');

    Route::get('/buku/{buku}/download', [BukuController::class, 'download'])
        ->name('buku.download')
        ->middleware('role:admin,petugas,anggota');

    // Tambah & hapus: hanya admin
    Route::middleware('role:admin')->group(function () {
        // /buku/create harus di atas /buku/{buku}
        Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
        Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
        Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');
    });

    // Edit & update: admin dan petugas
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])->name('buku.edit');
        Route::put('/buku/{buku}', [BukuController::class, 'update'])->name('buku.update');
    });

    // Detail: semua role (paling bawah karena pakai parameter)
    Route::get('/buku/{buku}', [BukuController::class, 'show'])
        ->name('buku.show')
        ->middleware('role:admin,petugas,anggota');
});

// ROUTES AUTENTIKASI (Bab 18)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegistrationForm']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');