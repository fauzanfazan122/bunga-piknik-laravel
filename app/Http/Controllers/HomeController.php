<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Ulasan;

class HomeController extends Controller
{
    public function index()
    {
        $produk = Produk::latest()->take(4)->get();
        $ulasanTerbaru = Ulasan::with('pesanan.pelanggan')
            ->whereBetween('bintang', [4, 5])
            ->latest()
            ->take(5)
            ->get();

        return view('user.home', [
            'produk' => $produk,
            'ulasanTerbaru' => $ulasanTerbaru,
            'title' => 'Bunga Piknik'
        ]);
    }
}
