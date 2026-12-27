<?php
use App\Http\Controllers\{LaundryController as C, PelangganController as P};
use Illuminate\Support\Facades\Route;

Route::view('/', 'home', ['layanan' => null])->name('home');
Route::get('/lacak', [C::class, 'lacak'])->middleware('throttle:30,1')->name('lacak');
Route::view('/login', 'login')->name('login');
Route::post('/login', [C::class, 'login'])->middleware('throttle:5,1,login');

Route::view('/masuk', 'masuk')->name('masuk');
Route::post('/masuk', [P::class, 'masuk'])->middleware('throttle:5,1,masuk');
Route::view('/daftar', 'daftar')->name('daftar');
Route::post('/daftar', [P::class, 'daftar'])->middleware('throttle:5,1,daftar');
Route::middleware('auth:pelanggan')->group(function () {
    Route::get('/akun', [P::class, 'akun'])->name('akun');
    Route::post('/keluar', [P::class, 'keluar'])->name('keluar');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [C::class, 'logout'])->name('logout');
    Route::get('/dashboard', [C::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan/baru', [C::class, 'baru'])->name('pesanan.baru');
    Route::post('/pesanan', [C::class, 'simpan'])->name('pesanan.simpan');
    Route::patch('/pesanan/{pesanan}', [C::class, 'status'])->name('pesanan.status');
    Route::get('/layanan', [C::class, 'layanan'])->name('layanan');
    Route::post('/layanan/{layanan?}', [C::class, 'simpanLayanan'])->name('layanan.simpan');
    Route::get('/laporan', [C::class, 'laporan'])->name('laporan');
});
