<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'cari' => 'nullable|string|max:100',
            'kategori' => 'nullable|string|max:100',
            'jenis' => 'nullable|in:penjualan,penyewaan',
            'harga' => 'nullable|in:di_bawah_100000,100000_300000,di_atas_300000',
            'urutkan' => 'nullable|in:terbaru,harga_terendah,harga_tertinggi'
        ]);

        $produk = Produk::query()
            ->when($filter['cari'] ?? null, function ($query, $cari) {
                $query->where(function ($query) use ($cari) {
                    $query->where('nama', 'like', '%' . $cari . '%')
                        ->orWhere('deskripsi', 'like', '%' . $cari . '%');
                });
            })
            ->when($filter['kategori'] ?? null, function ($query, $kategori) {
                $query->whereRaw('LOWER(kategori) = ?', [mb_strtolower($kategori)]);
            })
            ->when($filter['jenis'] ?? null, function ($query, $jenis) {
                $query->whereRaw('LOWER(jenis) = ?', [$jenis]);
            })
            ->when(($filter['harga'] ?? null) === 'di_bawah_100000', fn ($query) => $query->where('harga', '<', 100000))
            ->when(($filter['harga'] ?? null) === '100000_300000', fn ($query) => $query->whereBetween('harga', [100000, 300000]))
            ->when(($filter['harga'] ?? null) === 'di_atas_300000', fn ($query) => $query->where('harga', '>', 300000))
            ->when(($filter['urutkan'] ?? 'terbaru') === 'harga_terendah', fn ($query) => $query->orderBy('harga'))
            ->when(($filter['urutkan'] ?? 'terbaru') === 'harga_tertinggi', fn ($query) => $query->orderByDesc('harga'))
            ->when(($filter['urutkan'] ?? 'terbaru') === 'terbaru', fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        $kategori = Kategori::withCount('produk')->orderBy('nama')->get();

        return view('user.produk', [
            'produk' => $produk,
            'kategori' => $kategori,
            'filter' => $filter,
            'jumlahProduk' => Produk::count(),
            'title' => 'Katalog Produk'
        ]);
    }

    public function show($id)
    {
        return view('user.produk.detail', [
            'produk' => Produk::findOrFail($id),
            'title' => 'Detail Produk'
        ]);
    }
}
