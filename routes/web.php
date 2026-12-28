<?php

use App\Http\Controllers\BackOffice\AuthController;
use App\Http\Controllers\BackOffice\DashboardController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\BackOffice\ProdukController as ProdukBackOffice;
use App\Http\Controllers\BackOffice\KategoriController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BahasaController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\BackOffice\PesananController;
use App\Http\Controllers\BackOffice\PengaturanTokoController;
use App\Http\Controllers\BackOffice\AgendaController;



Route::get('/', [HalamanController::class, 'home'])->name('home');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
// {produk:slug} artinya: carikan produk berdasarkan kolom slug
Route::get('/produk/{produk:slug}', [ProdukController::class, 'show'])->name('produk.show');

Route::get('/bahasa/{kode}', [BahasaController::class, 'ganti'])->name('bahasa.ganti');

Route::controller(KeranjangController::class)->prefix('keranjang')->name('keranjang.')->group(function () {

    Route::get('/',                    'index')->name('index');
    Route::post('/tambah/{produk}',    'tambah')->name('tambah');
    Route::patch('/{produk}',          'ubah')->name('ubah');
    Route::delete('/{produk}',         'hapus')->name('hapus');
    Route::delete('/',                 'kosongkan')->name('kosongkan');

});


Route::controller(CheckoutController::class)->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'proses')->name('proses');
    Route::get('/selesai/{pesanan:kode_pesanan}', 'selesai')->name('selesai');

    // ---- baru di Pertemuan 9 ----
    Route::get('/belum-bayar/{pesanan:kode_pesanan}', 'belumBayar')->name('belum_bayar');
    Route::post('/bayar/{pesanan:kode_pesanan}', 'bayar')
        ->middleware('throttle:5,1')
        ->name('bayar');
});


Route::get('/pesanan',                  [PesananController::class, 'index'])->name('pesanan.index');
Route::get('/pesanan/{pesanan}',        [PesananController::class, 'show'])->name('pesanan.show');
Route::patch('/pesanan/{pesanan}/status', [PesananController::class, 'ubahStatus'])->name('pesanan.status');

Route::prefix('back-office')->name('back_office.')->group(function () {

    // Boleh diakses siapa saja
    Route::get('/login',  [AuthController::class, 'tampilkanForm'])->name('login');
    Route::post('/login', [AuthController::class, 'proses'])->name('login.proses');

    // Hanya untuk admin yang sudah login
    Route::middleware('admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

         Route::resource('kategori', KategoriController::class)->except(['show']);
         Route::resource('produk', ProdukBackOffice::class)->except(['show']);

        Route::controller(AgendaController::class)->prefix('agenda')->name('agenda.')->group(function () {
            Route::get('/data', 'data')->name('data');
            Route::post('/', 'store')->name('store');
            Route::put('/{agenda}', 'update')->name('update');
            Route::patch('/{agenda}/geser', 'geser')->name('geser');
            Route::delete('/{agenda}', 'destroy')->name('destroy');
        });


    });

      // pesanan
    Route::get('/pesanan',                  [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}',        [PesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}/status', [PesananController::class, 'ubahStatus'])->name('pesanan.status');

    Route::get('/pengaturan-toko', [PengaturanTokoController::class, 'edit'])->name('pengaturan_toko.edit');
Route::put('/pengaturan-toko', [PengaturanTokoController::class, 'update'])->name('pengaturan_toko.update');

});
