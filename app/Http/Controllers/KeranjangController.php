<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $items = $this->ambilItem($cart);

        return view('user.keranjang.index', [
            'items' => $items,
            'subtotal' => $items->sum('subtotal'),
            'jenis' => $items->first()['jenis'] ?? null,
            'title' => 'Keranjang Belanja'
        ]);
    }

    public function tambah(Request $request, $id)
    {
        $validasi = $request->validate([
            'jumlah' => 'required|integer|min:1|max:50'
        ]);

        $produk = Produk::findOrFail($id);
        $jenis = mb_strtolower($produk->jenis);
        $cart = $request->session()->get('cart', []);

        if ($produk->stock < 1) {
            return back()->with('error', 'Produk sedang habis.');
        }

        $jenisKeranjang = $this->jenisKeranjang($cart);

        if ($jenisKeranjang && $jenisKeranjang !== $jenis) {
            return back()->with('error', 'Pembelian dan penyewaan dibuat dalam pesanan terpisah. Selesaikan atau kosongkan keranjang terlebih dahulu.');
        }

        $jumlahBaru = ($cart[$id]['jumlah'] ?? 0) + $validasi['jumlah'];

        if ($jumlahBaru > $produk->stock) {
            return back()->with('error', 'Jumlah melebihi stok produk yang tersedia.');
        }

        $cart[$id] = [
            'jumlah' => $jumlahBaru,
            'jenis' => $jenis
        ];

        $request->session()->put('cart', $cart);

        return redirect()->route('keranjang.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function perbarui(Request $request, $id)
    {
        $validasi = $request->validate([
            'jumlah' => 'required|integer|min:1|max:50'
        ]);

        $cart = $request->session()->get('cart', []);

        if (!array_key_exists($id, $cart)) {
            return redirect()->route('keranjang.index')->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $produk = Produk::findOrFail($id);

        if ($validasi['jumlah'] > $produk->stock) {
            return back()->with('error', 'Jumlah melebihi stok produk yang tersedia.');
        }

        $cart[$id]['jumlah'] = $validasi['jumlah'];
        $request->session()->put('cart', $cart);

        return redirect()->route('keranjang.index')->with('success', 'Jumlah produk diperbarui.');
    }

    public function hapus(Request $request, $id)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$id]);
        $request->session()->put('cart', $cart);

        return redirect()->route('keranjang.index')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function kosongkan(Request $request)
    {
        $request->session()->forget('cart');

        return redirect()->route('keranjang.index')->with('success', 'Keranjang dikosongkan.');
    }

    public function checkout(Request $request)
    {
        $items = $this->ambilItem($request->session()->get('cart', []));

        if ($items->isEmpty()) {
            return redirect()->route('produk')->with('error', 'Keranjang Anda masih kosong.');
        }

        return view('user.keranjang.checkout', [
            'items' => $items,
            'jenis' => $items->first()['jenis'],
            'subtotal' => $items->sum('subtotal'),
            'biayaPengiriman' => 0,
            'user' => $request->user(),
            'title' => $items->first()['jenis'] === 'penyewaan' ? 'Konfirmasi Penyewaan' : 'Konfirmasi Pembelian'
        ]);
    }

    private function ambilItem(array $cart)
    {
        if (empty($cart)) {
            return collect();
        }

        $produk = Produk::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)->map(function ($item, $id) use ($produk) {
            $dataProduk = $produk->get($id);

            if (!$dataProduk) {
                return null;
            }

            $jumlah = max(1, (int) ($item['jumlah'] ?? 1));

            return [
                'produk' => $dataProduk,
                'jumlah' => $jumlah,
                'jenis' => mb_strtolower($dataProduk->jenis),
                'subtotal' => (float) $dataProduk->harga * $jumlah
            ];
        })->filter()->values();
    }

    private function jenisKeranjang(array $cart): ?string
    {
        if (empty($cart)) {
            return null;
        }

        $idProduk = array_keys($cart);
        $produk = Produk::whereIn('id', $idProduk)->first();

        return $produk ? mb_strtolower($produk->jenis) : null;
    }
}
