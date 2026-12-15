<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AsistenAiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfilController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// katalog produk
Route::get('produk', [ProdukController::class, 'index'])->name('produk');
Route::get('produk/{id}', [ProdukController::class, 'show'])->name('produk.show');

// halaman informasi
Route::get('tentang', function () {
    return view('user.tentang', ['title' => 'Tentang Kami']);
})->name('tentang');

Route::get('kontak', function () {
    return view('user.kontak', ['title' => 'Bantuan']);
})->name('kontak');

// autentikasi pengunjung
Route::middleware('guest-only')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('proses-login', [AuthController::class, 'prosesLogin'])->name('proses.login');
    Route::get('register', [AuthController::class, 'register'])->name('register');
    Route::post('proses-register', [AuthController::class, 'prosesRegister'])->name('proses.register');
});

// fitur pelanggan
Route::middleware('pelanggan')->group(function () {
    Route::get('keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('keranjang/tambah/{id}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::patch('keranjang/{id}', [KeranjangController::class, 'perbarui'])->name('keranjang.update');
    Route::delete('keranjang/{id}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
    Route::delete('keranjang', [KeranjangController::class, 'kosongkan'])->name('keranjang.kosongkan');
    Route::get('checkout', [KeranjangController::class, 'checkout'])->name('keranjang.checkout');
    Route::post('pesanan', [PesananController::class, 'buat'])->name('pesanan.buat');
    Route::get('riwayat', [PesananController::class, 'index'])->name('riwayat');
    Route::delete('pesanan/{id}', [PesananController::class, 'hapusRiwayat'])->name('pesanan.hapus');
    Route::get('pesanan/{id}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('pesanan/{id}/batal', [PesananController::class, 'batal'])->name('pesanan.batal');
    Route::post('pesanan/{id}/setujui-ongkir', [PesananController::class, 'setujuiOngkir'])->name('pesanan.setujui-ongkir');
    Route::post('pesanan/{id}/bukti', [PesananController::class, 'kirimBukti'])->name('pesanan.kirim-bukti');
    Route::post('pesanan/{id}/ulasan', [PesananController::class, 'simpanUlasan'])->name('pesanan.ulasan');
    Route::get('pesanan/{id}/bukti', [PesananController::class, 'lihatBukti'])->name('pesanan.unduh-bukti');
    Route::get('pesanan/{id}/ktp', [PesananController::class, 'lihatKtp'])->name('pesanan.ktp');
    Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('tanya-ai', [AsistenAiController::class, 'pelanggan'])->name('ai.index');
    Route::post('tanya-ai/chat', [AsistenAiController::class, 'chat'])->middleware('throttle:10,1')->name('ai.chat');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});

// fitur admin
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::get('produk', [AdminController::class, 'produk'])->name('produk.index');
    Route::get('produk/create', [AdminController::class, 'createProduk'])->name('produk.create');
    Route::post('produk', [AdminController::class, 'storeProduk'])->name('produk.store');
    Route::get('produk/{id}/edit', [AdminController::class, 'editProduk'])->name('produk.edit');
    Route::get('produk/{id}', [AdminController::class, 'showProduk'])->name('produk.show');
    Route::post('produk/{id}', [AdminController::class, 'updateProduk'])->name('produk.update');
    Route::delete('produk/{id}', [AdminController::class, 'destroyProduk'])->name('produk.destroy');
    Route::post('kategori', [AdminController::class, 'storeKategori'])->name('kategori.store');

    Route::get('tanya-ai', [AsistenAiController::class, 'admin'])->name('ai.index');
    Route::post('tanya-ai/chat', [AsistenAiController::class, 'chat'])->middleware('throttle:10,1')->name('ai.chat');
    Route::redirect('stok', '/admin/tanya-ai')->name('stok.index');

    Route::get('transaksi', [AdminController::class, 'transaksi'])->name('transaksi.index');
    Route::get('transaksi/{id}/bukti', [AdminController::class, 'lihatBuktiPembayaran'])->name('transaksi.bukti');
    Route::get('transaksi/{id}/ktp', [AdminController::class, 'lihatKtp'])->name('transaksi.ktp');
    Route::delete('transaksi/{id}', [AdminController::class, 'hapusTransaksi'])->name('transaksi.hapus');
    Route::get('transaksi/{id}', [AdminController::class, 'showTransaksi'])->name('transaksi.show');
    Route::patch('transaksi/{id}', [AdminController::class, 'updateTransaksi'])->name('transaksi.update');
    Route::patch('transaksi/{id}/ongkir', [AdminController::class, 'updateOngkir'])->name('transaksi.ongkir');

    Route::get('pelanggan', [AdminController::class, 'pelanggan'])->name('pelanggan.index');
    Route::get('pelanggan/{id}', [AdminController::class, 'showPelanggan'])->name('pelanggan.show');

    Route::get('laporan', [AdminController::class, 'laporan'])->name('laporan.index');
    Route::get('laporan/cetak', [AdminController::class, 'cetakLaporan'])->name('laporan.cetak');
    Route::get('laporan/ekspor', [AdminController::class, 'cetakLaporan'])->name('laporan.ekspor');
    Route::get('pengaturan', [AdminController::class, 'pengaturan'])->name('pengaturan.index');
    Route::put('pengaturan', [AdminController::class, 'updatePengaturan'])->name('pengaturan.update');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});

// route sementara untuk pengecekan lokal
Route::get('tes', function (Request $request) {
    $pesan = $request->all();
    return 'produk yang di cari adalah : ' . ($pesan['nama'] ?? '');
});
