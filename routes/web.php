<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

use Illuminate\Http\Request;


Route::get('/', [HomeController::class, "index"]);

// produk
Route::get('produk', [ProdukController::class, "index"])->name('produk');

// riwayat
Route::get('riwayat', function () {
   return view('riwayat', [
      'title' => 'Riwayat'
   ]);
})->name("riwayat");

// tentang
Route::get('tentang', function () {
   return view('tentang', [
      'title' => 'Tentang'
   ]);
})->name("tentang");

// kontak
Route::get('kontak', function () {
   return view('kontak', [
      'title' => 'Kontak'
   ]);
})->name("kontak");

// autentikasi pengunjung
Route::middleware('guest-only')->group(function () {
   // login
   Route::get('login', [AuthController::class, "login"])->name("login");

   // proses login
   Route::post('proses-login', [AuthController::class, "prosesLogin"])->name("proses.login");

   // register
   Route::get('register', [AuthController::class, "register"])->name("register");

   // proses register
   Route::post('proses-register', [AuthController::class, "prosesRegister"])->name("proses.register");
});

// admin
Route::get('admin', [AdminController::class, "index"])->name("admin")->middleware('admin');


// admin produk
Route::get('admin/produk', [AdminController::class, "produk"])->name("admin.produk.index")->middleware('admin');

// admin produk create
Route::get('admin/produk/create', [AdminController::class, "createProduk"])->name("admin.produk.create")->middleware('admin');

// admin produk store
Route::post('admin/produk', [AdminController::class, "storeProduk"])->name("admin.produk.store")->middleware('admin');

// admin kategori
Route::post('admin/kategori', [AdminController::class, "storeKategori"])->name("admin.kategori.store")->middleware('admin');

// admin detail produk
Route::get('admin/produk/{id}', [AdminController::class, "showProduk"])->name('admin.produk.show')->middleware('admin');

// admin edit produk
Route::get('admin/produk/edit/{id}', [AdminController::class, "editProduk"])->name('admin.produk.edit')->middleware('admin');

// admin update produk
Route::post('admin/produk/update/{id}', [AdminController::class, "updateProduk"])->name('admin.produk.update')->middleware('admin');

// admin hapus produk
Route::delete('admin/produk/{id}', [AdminController::class, "destroyProduk"])->name('admin.produk.destroy')->middleware('admin');


// admin stok
Route::get('admin/stok', [AdminController::class, "stok"])->name("admin.stok.index")->middleware('admin');

// admin transaksi
Route::get('admin/transaksi', [AdminController::class, "transaksi"])->name("admin.transaksi.index")->middleware('admin');

// admin pelanggan
Route::get('admin/pelanggan', [AdminController::class, "pelanggan"])->name("admin.pelanggan.index")->middleware('admin');

// admin pelanggan
Route::get('admin/pelanggan/{id}', [AdminController::class, "showPelanggan"])->name("admin.pelanggan.show")->middleware('admin');


// admin laporan
Route::get('admin/laporan', [AdminController::class, "laporan"])->name("admin.laporan.index")->middleware('admin');

// pengaturan
Route::get('admin/pengaturan', [AdminController::class, "pengaturan"])->name("admin.pengaturan.index")->middleware('admin');

// logout
Route::get('admin/logout', [AuthController::class, "logout"])->name("admin.logout")->middleware('admin');


// tes
Route::get('logout', [AuthController::class, "logout"])->name("logout")->middleware('auth');
