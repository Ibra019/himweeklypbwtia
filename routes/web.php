<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Middleware\CekLogin;
use Illuminate\Support\Facades\Route;

// ================= FRONTEND =================

Route::get('/', function () {
    return view('home', [
        "title" => "Home",
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        "title" => "Profile",
        "name" => "Ibrahim",
        "nim" => "13242520019",
        "prodi" => "Teknologi Informasi",
        "gambar" => "images/LAs.jpg",
    ]);
});

Route::get('/contact', function () {
    return view('contact', [
        "title" => "Contact",
    ]);
});

// Routing Berita
Route::get('/berita', [BeritaController::class, 'tampildata']);


// ================= LOGIN =================

Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/proseslogin', [AuthController::class, 'proseslogin'])
    ->middleware('throttle:5,1')
    ->name('proseslogin');


// ================= BACKEND =================

Route::middleware([CekLogin::class])->group(function () {

    // Menampilkan data mahasiswa
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('mahasiswa');

    // Tambah mahasiswa
    Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])
        ->name('tambahmahasiswa');

    Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])
        ->name('insertmahasiswa');

    // Edit mahasiswa
    Route::get('/tampildata/{id}', [MahasiswaController::class, 'tampildata'])
        ->name('tampildata');

    Route::post('/editmahasiswa/{id}', [MahasiswaController::class, 'editmahasiswa'])
        ->name('editmahasiswa');

    // Hapus mahasiswa
    Route::delete('/deletemahasiswa/{id}', [MahasiswaController::class, 'deletemahasiswa'])
        ->name('deletemahasiswa');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});