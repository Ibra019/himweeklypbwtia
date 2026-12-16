
<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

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
//Routing Berita
Route::get('/berita', [BeritaController::class, 'tampildata']);

// Routing  Data mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');

Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])->name('tambahmahasiswa');

Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])->name('insertmahasiswa');
/// update
Route::get('/tampildata/{id}', [MahasiswaController::class, 'tampildata'])->name('tampildata');

Route::post('/editmahasiswa/{id}', [MahasiswaController::class, 'editmahasiswa'])->name('editmahasiswa');
// Routing Delete Data
Route::delete('/deletemahasiswa/{id}', [MahasiswaController::class, 'deletemahasiswa'])->name('deletemahasiswa');