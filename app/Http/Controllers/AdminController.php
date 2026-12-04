<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        // hitung data dari database
        $jumlahProduk = Produk::count();
        $jumlahPelanggan = User::where('role', 'pelanggan')->count();


        return view(
            'admin.dashboard',

            [
                'title' => 'Admin Dashboard',
                'jumlahProduk' => $jumlahProduk,
                'jumlahPelanggan' => $jumlahPelanggan
            ]

        );
    }
    public function produk()
    {
        // DATA REAL   
        $dataProduk = Produk::all();

        return view('admin.produk.index', [
            'produk' => $dataProduk,
            'kategori' => Kategori::orderBy('nama')->get(),
            'title' => 'Produk'
        ]);
    }

    public function createProduk()
    {
        return view('admin.produk.create', [
            'kategori' => Kategori::orderBy('nama')->get(),
            'title' => 'Tambah Produk'
        ]);
    }

    public function storeProduk(Request $request)
    {

        // validasi input
        $validasi = $request->validate(
            [
                'nama' => 'required',
                'deskripsi' => 'required',
                'kategori' => 'required|string|exists:tb_kategori,nama',
                'jenis' => 'required',
                'harga' => 'required',
                'stock' => 'required',
                'gambar' => 'required'
            ],

            // pesan error
            [
                'nama.required' => 'Nama produk harus diisi.',
                'deskripsi.required' => 'Deskripsi produk harus diisi.',
                'kategori.required' => 'Kategori produk harus diisi.',
                'kategori.exists' => 'Kategori produk tidak valid.',
                'jenis.required' => 'Jenis produk harus diisi.',
                'harga.required' => 'Harga produk harus diisi.',
                'stock.required' => 'Stok produk harus diisi.',
                'gambar.required' => 'Gambar produk harus diisi.'
            ]
        );

        // simpan gambar
        $gambar = $validasi['gambar']->store('produk', 'public');

        // simpan data ke database
        produk::create([
            'nama' => $validasi['nama'],
            'deskripsi' => $validasi['deskripsi'],
            'kategori' => $validasi['kategori'],
            'jenis' => $validasi['jenis'],
            'harga' => $validasi['harga'],
            'stock' => $validasi['stock'],
            'gambar' => $gambar
        ]);

        return redirect()->route('admin.produk.create')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function showProduk($id)
    {
        // ambil data
        $produk = Produk::where('id', $id)->first();
        return view('admin.produk.show', [
            'produk' => $produk
        ]);
    }

    public function editProduk($id)
    {
        // ambil data
        $produk = Produk::where('id', $id)->first();
        return view('admin.produk.edit', [
            'produk' => $produk,
            'kategori' => Kategori::orderBy('nama')->get(),
            'title' => 'Edit Produk'
        ]);
    }

    public function updateProduk(Request $request, $id)
    {
        // validasi input
        $validasi = $request->validate(
            [
                'nama' => 'required',
                'deskripsi' => 'required',
                'kategori' => 'required|string|exists:tb_kategori,nama',
                'jenis' => 'required',
                'harga' => 'required',
                'stock' => 'required',
                'gambar' => 'nullable'
            ],

            // pesan error
            [
                'nama.required' => 'Nama produk harus diisi.',
                'deskripsi.required' => 'Deskripsi produk harus diisi.',
                'kategori.required' => 'Kategori produk harus diisi.',
                'kategori.exists' => 'Kategori produk tidak valid.',
                'jenis.required' => 'Jenis produk harus diisi.',
                'harga.required' => 'Harga produk harus diisi.',
                'stock.required' => 'Stok produk harus diisi.'
            ]
        );

        // ambil data produk
        $produk = Produk::where('id', $id)->first();

        // simpan gambar jika ada
        if ($request->hasFile('gambar')) {
            // hapus gambar lama
            Storage::disk('public')->delete($produk->gambar);
        
            // simpan
            $gambar = $validasi['gambar']->store('produk', 'public');

            $produk->gambar = $gambar;
        }

        // update data ke database
        $produk->nama = $validasi['nama'];
        $produk->deskripsi = $validasi['deskripsi'];
        $produk->kategori = $validasi['kategori'];
        $produk->jenis = $validasi['jenis'];
        $produk->harga = $validasi['harga'];
        $produk->stock = $validasi['stock'];
        $produk->save();

        return redirect()->route('admin.produk.edit', ['id' => $id])->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroyProduk($id)
    {
        // ambil data produk
        $produk = Produk::findOrFail($id);
        $gambar = $produk->gambar;

        // hapus data produk
        $produk->delete();

        // hapus gambar produk
        if ($gambar) {
            Storage::disk('public')->delete($gambar);
        }

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function storeKategori(Request $request)
    {
        // rapikan nama kategori agar tidak berbeda hanya karena huruf besar atau spasi
        $request->merge([
            'nama' => mb_strtolower(trim((string) $request->input('nama')))
        ]);

        // validasi input
        $validasi = $request->validate(
            [
                'nama' => 'required|string|max:100|unique:tb_kategori,nama'
            ],
            [
                'nama.required' => 'Nama kategori harus diisi.',
                'nama.max' => 'Nama kategori maksimal 100 karakter.',
                'nama.unique' => 'Kategori tersebut sudah tersedia.'
            ]
        );

        // simpan kategori
        $kategori = Kategori::create($validasi);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Kategori berhasil ditambahkan.',
                'kategori' => [
                    'nama' => $kategori->nama,
                    'label' => ucwords($kategori->nama)
                ]
            ], 201);
        }

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function stok()
    {
        return view('admin.stok.index', [
            'title' => 'Kelola Stok'
        ]);
    }

    public function transaksi()
    {
        return view('admin.transaksi.index', [
            'title' => 'Kelola Transaksi'
        ]);
    }
    public function pelanggan(Request $request)
    {
        $request->validate([
            'cari' => 'nullable|string|max:100'
        ]);

        $cari = $request->query('cari');
        $pelanggan = User::where('role', 'pelanggan')
            ->when($cari, function ($query, $cari) {
                $query->where(function ($query) use ($cari) {
                    $query->where('nama', 'like', '%' . $cari . '%')
                        ->orWhere('email', 'like', '%' . $cari . '%')
                        ->orWhere('no_hp', 'like', '%' . $cari . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', [
            'title' => 'Kelola Pelanggan',
            'pelanggan' => $pelanggan,
            'cari' => $cari
        ]);
    }

    public function showPelanggan($id)
    {
        // ambil data
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);
        return view('admin.pelanggan.show', [
            'title' => 'Detail Pelanggan',
            'pelanggan' => $pelanggan
        ]);
    }

    public function laporan()
    {
        return view('admin.laporan.index', [
            'title' => 'Kelola Laporan'
        ]);
    }
    public function pengaturan()
    {
        return view('admin.pengaturan.index', [
            'title' => 'Kelola Pengaturan'
        ]);
    }
}
