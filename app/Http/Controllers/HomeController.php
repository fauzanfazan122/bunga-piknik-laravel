<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
    {
        $produk = Produk::latest()->take(4)->get();

        return view('user.home', [
            'produk' => $produk,
            'title' => 'Bunga Piknik'
        ]);
    }
}
