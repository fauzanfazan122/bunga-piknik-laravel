<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produkContoh = [
            ['Mawar Merah Klasik', 'Rangkaian mawar merah segar untuk hadiah dan perayaan.', 'bunga segar', 185000, 18, 'mawar-merah.png', 'Penjualan'],
            ['Lily Putih Elegan', 'Lily putih segar dengan tampilan sederhana dan anggun.', 'bunga segar', 225000, 12, 'bunga-putih.jpg', 'Penjualan'],
            ['Mawar Hitam Premium', 'Mawar berwarna gelap untuk rangkaian yang unik.', 'bunga segar', 275000, 8, 'mawar-hitam.jpg', 'Penjualan'],
            ['Bucket Mawar Romantis', 'Bucket mawar merah dengan bungkus dan pita.', 'bucket bunga', 320000, 10, 'mawar-merah.png', 'Penjualan'],
            ['Bucket Lily Putih', 'Perpaduan lily putih dalam bucket bernuansa lembut.', 'bucket bunga', 350000, 9, 'bunga-putih.jpg', 'Penjualan'],
            ['Bucket Mawar Monokrom', 'Bucket mawar gelap untuk ucapan yang berkesan.', 'bucket bunga', 390000, 6, 'mawar-hitam.jpg', 'Penjualan'],
            ['Wedding Bouquet Putih', 'Rangkaian bunga putih untuk hari pernikahan.', 'wedding bucket', 650000, 5, 'bunga-putih.jpg', 'Penjualan'],
            ['Wedding Bouquet Merah', 'Rangkaian mawar merah untuk dekorasi dan sesi foto.', 'wedding bucket', 725000, 5, 'mawar-merah.png', 'Penjualan'],
            ['Wedding Bouquet Klasik', 'Bouquet klasik untuk kebutuhan acara pernikahan.', 'wedding bucket', 250000, 4, 'mawar-hitam.jpg', 'Penyewaan'],
            ['Wedding Bouquet Lily', 'Bouquet lily untuk disewa sebagai pelengkap acara.', 'wedding bucket', 285000, 3, 'bunga-putih.jpg', 'Penyewaan'],
        ];

        $gambarSumber = [
            'mawar-merah.png' => 'images/dummy-bunga/mawar-merah.png',
            'bunga-putih.jpg' => 'images/dummy-bunga/bunga-putih.jpg',
            'mawar-hitam.jpg' => 'images/dummy-bunga/mawar-hitam.jpg',
        ];

        foreach ($gambarSumber as $nama => $path) {
            if (is_file(public_path($path))) {
                Storage::disk('public')->put('produk/dummy-' . $nama, file_get_contents(public_path($path)));
            }
        }

        foreach ($produkContoh as [$nama, $deskripsi, $namaKategori, $harga, $stock, $namaGambar, $jenis]) {
            $kategori = Kategori::firstOrCreate(['nama' => $namaKategori]);

            Produk::firstOrCreate(
                ['nama' => $nama],
                [
                    'deskripsi' => $deskripsi,
                    'kategori' => $kategori->nama,
                    'jenis' => $jenis,
                    'harga' => $harga,
                    'stock' => $stock,
                    'gambar' => 'produk/dummy-' . $namaGambar,
                ]
            );
        }
    }
}
