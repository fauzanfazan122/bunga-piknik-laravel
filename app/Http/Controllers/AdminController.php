<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\DetailPesanan;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\User;
use App\Models\Ulasan;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $tanggalAkhir = now()->startOfDay();
        $tanggalAwal = $tanggalAkhir->copy()->subDays(6);
        $pesananGrafik = Pesanan::where('status_pembayaran', 'terverifikasi')
            ->whereDate('created_at', '>=', $tanggalAwal->toDateString())
            ->whereDate('created_at', '<=', $tanggalAkhir->toDateString())
            ->get();
        $titikGrafik = $this->buatTitikGrafik($pesananGrafik, $tanggalAwal, $tanggalAkhir, 7);
        $dataPie = $this->dataProdukGrafik();

        return view('admin.dashboard', [
            'title' => 'Admin Dashboard',
            'jumlahProduk' => Produk::count(),
            'jumlahPelanggan' => User::where('role', 'pelanggan')->count(),
            'pesananBaru' => Pesanan::where('status', 'menunggu_pembayaran')->count(),
            'pendapatan' => Pesanan::where('status_pembayaran', 'terverifikasi')->sum('total'),
            'pesananTerbaru' => Pesanan::with('pelanggan')->latest()->take(5)->get(),
            'titikGrafik' => $titikGrafik,
            'nilaiGrafik' => $pesananGrafik->sum('total'),
            'produkGrafik' => $dataPie['items'],
            'pieGradient' => $dataPie['gradient'],
            'totalProdukGrafik' => $dataPie['total'],
            'ulasanTerbaru' => Ulasan::with('pesanan.pelanggan')->latest()->take(10)->get(),
        ]);
    }
    public function produk(Request $request)
    {
        $filter = $request->validate([
            'cari' => 'nullable|string|max:100',
            'kategori' => 'nullable|string|max:100',
            'jenis' => 'nullable|in:semua,penjualan,penyewaan'
        ]);

        $dataProduk = Produk::query()
            ->when($filter['cari'] ?? null, fn ($query, $cari) => $query->where('nama', 'like', '%' . $cari . '%'))
            ->when($filter['kategori'] ?? null, fn ($query, $kategori) => $query->where('kategori', $kategori))
            ->when(($filter['jenis'] ?? 'semua') !== 'semua', fn ($query) => $query->whereRaw('LOWER(jenis) = ?', [$filter['jenis']]))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.produk.index', [
            'produk' => $dataProduk,
            'kategori' => Kategori::orderBy('nama')->get(),
            'filter' => $filter,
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
                'nama' => 'required|string|max:100|unique:tb_produk,nama',
                'deskripsi' => 'required|string|max:255',
                'kategori' => 'required|string|exists:tb_kategori,nama',
                'jenis' => 'required|in:penjualan,penyewaan',
                'harga' => 'required|numeric|min:0|max:99999999',
                'stock' => 'required|integer|min:0',
                'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048'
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
        Produk::create([
            'nama' => $validasi['nama'],
            'deskripsi' => $validasi['deskripsi'],
            'kategori' => $validasi['kategori'],
            'jenis' => ucfirst($validasi['jenis']),
            'harga' => $validasi['harga'],
            'stock' => $validasi['stock'],
            'gambar' => $gambar
        ]);

        return redirect()->route('admin.produk.create')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function showProduk($id)
    {
        // ambil data
        $produk = Produk::findOrFail($id);
        return view('admin.produk.show', [
            'produk' => $produk,
            'title' => 'Detail Produk'
        ]);
    }

    public function editProduk($id)
    {
        // ambil data
        $produk = Produk::findOrFail($id);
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
                'nama' => ['required', 'string', 'max:100', Rule::unique('tb_produk', 'nama')->ignore($id)],
                'deskripsi' => 'required|string|max:255',
                'kategori' => 'required|string|exists:tb_kategori,nama',
                'jenis' => 'required|in:penjualan,penyewaan',
                'harga' => 'required|numeric|min:0|max:99999999',
                'stock' => 'required|integer|min:0',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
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
        $produk = Produk::findOrFail($id);

        // simpan gambar jika ada
        if ($request->hasFile('gambar')) {
            $gambarLama = $produk->gambar;
            $gambar = $validasi['gambar']->store('produk', 'public');
            $produk->gambar = $gambar;
        }

        // update data ke database
        $produk->nama = $validasi['nama'];
        $produk->deskripsi = $validasi['deskripsi'];
        $produk->kategori = $validasi['kategori'];
        $produk->jenis = ucfirst($validasi['jenis']);
        $produk->harga = $validasi['harga'];
        $produk->stock = $validasi['stock'];
        $produk->save();

        if ($request->hasFile('gambar') && !empty($gambarLama)) {
            Storage::disk('public')->delete($gambarLama);
        }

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

    public function transaksi(Request $request)
    {
        $filter = $request->validate([
            'cari' => 'nullable|string|max:100',
            'status' => 'nullable|in:semua,menunggu_pembayaran,diproses,dikirim,selesai,belum_dimulai,sedang_disewa,belum_dikembalikan,sudah_dikembalikan,dibatalkan',
            'jenis' => 'nullable|in:semua,penjualan,penyewaan',
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari'
        ]);

        $pesanan = Pesanan::with('pelanggan')
            ->when($filter['cari'] ?? null, function ($query, $cari) {
                $query->where(function ($query) use ($cari) {
                    $query->where('kode', 'like', '%' . $cari . '%')
                        ->orWhereHas('pelanggan', fn ($pelanggan) => $pelanggan->where('nama', 'like', '%' . $cari . '%'));
                });
            })
            ->when(($filter['status'] ?? 'semua') !== 'semua', function ($query) use ($filter) {
                $status = $filter['status'];
                $hariIni = today()->toDateString();

                if ($status === 'belum_dikembalikan') {
                    $query->where('jenis', 'penyewaan')->where(function ($query) use ($hariIni) {
                        $query->where('status', 'belum_dikembalikan')
                            ->orWhere(function ($query) use ($hariIni) {
                                $query->whereIn('status', ['sedang_disewa', 'diproses', 'dikirim'])
                                    ->whereDate('tanggal_pengembalian', '<=', $hariIni);
                            });
                    });
                } elseif ($status === 'sedang_disewa') {
                    $query->where('jenis', 'penyewaan')->whereIn('status', ['sedang_disewa', 'diproses', 'dikirim'])
                        ->where(function ($query) use ($hariIni) {
                            $query->whereNull('tanggal_pengembalian')->orWhereDate('tanggal_pengembalian', '>', $hariIni);
                        });
                } elseif ($status === 'sudah_dikembalikan') {
                    $query->where('jenis', 'penyewaan')->where(function ($query) {
                        $query->where('status', 'sudah_dikembalikan')
                            ->orWhere('status', 'selesai');
                    });
                } elseif (in_array($status, ['belum_dimulai'], true)) {
                    $query->where('jenis', 'penyewaan')->where('status', $status);
                } elseif (in_array($status, ['diproses', 'dikirim', 'selesai'], true)) {
                    $query->where('jenis', 'penjualan')->where('status', $status);
                } else {
                    $query->where('status', $status);
                }
            })
            ->when(($filter['jenis'] ?? 'semua') !== 'semua', fn ($query) => $query->where('jenis', $filter['jenis']))
            ->when($filter['dari'] ?? null, fn ($query, $tanggal) => $query->whereDate('created_at', '>=', $tanggal))
            ->when($filter['sampai'] ?? null, fn ($query, $tanggal) => $query->whereDate('created_at', '<=', $tanggal))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.transaksi.index', [
            'title' => 'Kelola Transaksi',
            'pesanan' => $pesanan,
            'filter' => $filter
        ]);
    }

    public function showTransaksi($id)
    {
        return view('admin.transaksi.show', [
            'pesanan' => Pesanan::with(['pelanggan', 'detail', 'ulasan'])->findOrFail($id),
            'title' => 'Detail Transaksi'
        ]);
    }

    public function updateOngkir(Request $request, $id)
    {
        $validasi = $request->validate([
            'biaya_pengiriman' => 'required|numeric|min:0|max:99999999'
        ]);
        $berhasil = DB::transaction(function () use ($id, $validasi) {
            $pesanan = Pesanan::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($pesanan->metode_pengiriman !== 'diantar'
                || $pesanan->status_pengantaran !== 'menunggu_konfirmasi'
                || $pesanan->status === 'dibatalkan') {
                return false;
            }

            $pesanan->biaya_pengiriman = $validasi['biaya_pengiriman'];
            $pesanan->total = (float) $pesanan->subtotal + (float) $validasi['biaya_pengiriman'];
            $pesanan->status_pengantaran = 'ditawarkan';
            $pesanan->save();
            return true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Penawaran biaya antar tidak dapat diperbarui untuk pesanan ini.');
        }

        return back()->with('success', 'Penawaran biaya antar dikirim ke pelanggan.');
    }

    public function updateTransaksi(Request $request, $id)
    {
        $pesananAwal = Pesanan::select('id', 'jenis')->findOrFail($id);
        $validasi = $request->validate([
            'status' => ['required', Rule::in($pesananAwal->jenis === 'penyewaan'
                ? ['menunggu_pembayaran', 'belum_dimulai', 'sedang_disewa', 'belum_dikembalikan', 'sudah_dikembalikan', 'dibatalkan']
                : ['menunggu_pembayaran', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])],
            'status_pembayaran' => 'required|in:belum_dibayar,menunggu_verifikasi,terverifikasi,ditolak'
        ]);

        $berhasil = DB::transaction(function () use ($id, $validasi) {
            $pesanan = Pesanan::with('detail')->whereKey($id)->lockForUpdate()->firstOrFail();

            if ($pesanan->jenis === 'penyewaan'
                && !in_array($validasi['status'], ['menunggu_pembayaran', 'dibatalkan'], true)
                && $validasi['status_pembayaran'] !== 'terverifikasi') {
                return false;
            }

            if (($pesanan->status === 'dibatalkan' && $validasi['status'] !== 'dibatalkan')
                || ($validasi['status'] === 'dibatalkan'
                    && (in_array($pesanan->status, ['dikirim', 'selesai'], true)
                        || $pesanan->status_pembayaran === 'terverifikasi'
                        || $validasi['status_pembayaran'] === 'terverifikasi'))
                || ($validasi['status_pembayaran'] === 'terverifikasi' && !$pesanan->bukti_pembayaran_path)
                || (in_array($validasi['status'], ['diproses', 'dikirim', 'selesai'], true)
                    && $validasi['status_pembayaran'] !== 'terverifikasi')
                || ($validasi['status_pembayaran'] === 'terverifikasi'
                    && $pesanan->metode_pengiriman === 'diantar'
                    && $pesanan->status_pengantaran !== 'disetujui')) {
                return false;
            }

            $statusSebelumnya = $pesanan->status;
            $pesanan->status = $validasi['status'];
            $pesanan->status_pembayaran = $validasi['status_pembayaran'];

            if ($pesanan->jenis === 'penyewaan') {
                if ($pesanan->status === 'menunggu_pembayaran' && $pesanan->status_pembayaran === 'terverifikasi') {
                    $pesanan->status = 'belum_dimulai';
                }
            }

            if ($pesanan->jenis === 'penjualan'
                && $pesanan->status_pembayaran === 'terverifikasi'
                && $pesanan->status === 'menunggu_pembayaran') {
                $pesanan->status = 'diproses';
            }

            if ($validasi['status'] === 'dibatalkan' && $statusSebelumnya !== 'dibatalkan' && $pesanan->jenis === 'penjualan') {
                foreach ($pesanan->detail as $item) {
                    if ($item->produk_id) {
                        $produk = Produk::whereKey($item->produk_id)->lockForUpdate()->first();

                        if ($produk) {
                            $produk->stock += $item->jumlah;
                            $produk->save();
                        }
                    }
                }
            }

            $pesanan->save();
            return true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Perubahan status tidak sesuai dengan kondisi pembayaran atau pengiriman pesanan.');
        }

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function hapusTransaksi($id)
    {
        $berkasPesanan = DB::transaction(function () use ($id) {
            $pesanan = Pesanan::with('detail')->whereKey($id)->lockForUpdate()->firstOrFail();

            // Stok penjualan hanya dikembalikan bila belum dibayar dan belum pernah dibatalkan.
            if ($pesanan->jenis === 'penjualan'
                && $pesanan->status !== 'dibatalkan'
                && $pesanan->status_pembayaran !== 'terverifikasi') {
                foreach ($pesanan->detail as $item) {
                    if ($item->produk_id) {
                        $produk = Produk::whereKey($item->produk_id)->lockForUpdate()->first();

                        if ($produk) {
                            $produk->stock += $item->jumlah;
                            $produk->save();
                        }
                    }
                }
            }

            $berkas = array_filter([
                $pesanan->bukti_pembayaran_path,
                $pesanan->ktp_path,
            ]);

            $pesanan->delete();

            return $berkas;
        });

        foreach ($berkasPesanan as $berkas) {
            Storage::disk('local')->delete($berkas);
        }

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    public function lihatBuktiPembayaran($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        abort_unless($pesanan->bukti_pembayaran_path, 404);

        return $this->tampilkanFileLokal($pesanan->bukti_pembayaran_path, 'bukti-pembayaran');
    }

    public function lihatKtp($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        abort_unless($pesanan->ktp_path, 404);

        return $this->tampilkanFileLokal($pesanan->ktp_path, 'dokumen-ktp');
    }

    private function tampilkanFileLokal(string $path, string $folder)
    {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        abort_unless($path === $folder . '/' . basename($path), 404);
        abort_unless($disk->exists($path), 404);

        return response()->file($disk->path($path), [
            'Content-Type' => $disk->mimeType($path) ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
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
        $pelanggan = User::where('role', 'pelanggan')->with(['pesanan' => function ($query) {
            $query->with('detail')->latest()->take(5);
        }])->findOrFail($id);
        return view('admin.pelanggan.show', [
            'title' => 'Detail Pelanggan',
            'pelanggan' => $pelanggan,
            'jumlahPesanan' => $pelanggan->pesanan()->count(),
            'totalBelanja' => $pelanggan->pesanan()->where('status_pembayaran', 'terverifikasi')->sum('total')
        ]);
    }

    public function laporan(Request $request)
    {
        $filter = $request->validate([
            'jenis' => 'nullable|in:semua,penjualan,penyewaan',
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari'
        ]);

        $filter['jenis'] = $filter['jenis'] ?? 'semua';
        $filter['dari'] = $filter['dari'] ?? now()->startOfMonth()->toDateString();
        $filter['sampai'] = $filter['sampai'] ?? now()->toDateString();

        $dataPesanan = $this->dataLaporan($filter);
        $semuaRincian = $dataPesanan->groupBy(fn ($pesanan) => $pesanan->created_at->toDateString())
            ->map(function ($pesanan, $tanggal) {
                $penjualan = $pesanan->where('jenis', 'penjualan')->sum('total');
                $penyewaan = $pesanan->where('jenis', 'penyewaan')->sum('total');

                return [
                    'tanggal' => $tanggal,
                    'jumlah' => $pesanan->count(),
                    'penjualan' => $penjualan,
                    'penyewaan' => $penyewaan,
                    'total' => $penjualan + $penyewaan
                ];
            })->sortKeysDesc();

        $halaman = LengthAwarePaginator::resolveCurrentPage();
        $rincian = new LengthAwarePaginator(
            $semuaRincian->forPage($halaman, 10)->values(),
            $semuaRincian->count(),
            10,
            $halaman,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => $request->query()
            ]
        );
        $dataPie = $this->dataProdukGrafik($filter);

        return view('admin.laporan.index', [
            'title' => 'Kelola Laporan',
            'filter' => $filter,
            'rincian' => $rincian,
            'jumlahTransaksi' => $dataPesanan->count(),
            'totalPendapatan' => $dataPesanan->sum('total'),
            'jumlahPenjualan' => $dataPesanan->where('jenis', 'penjualan')->count(),
            'jumlahPenyewaan' => $dataPesanan->where('jenis', 'penyewaan')->count(),
            'rataRataPesanan' => $dataPesanan->isEmpty() ? 0 : $dataPesanan->avg('total'),
            'titikGrafik' => $this->buatTitikGrafik(
                $dataPesanan,
                \Illuminate\Support\Carbon::parse($filter['dari']),
                \Illuminate\Support\Carbon::parse($filter['sampai'])
            ),
            'produkGrafik' => $dataPie['items'],
            'pieGradient' => $dataPie['gradient'],
            'totalProdukGrafik' => $dataPie['total'],
        ]);
    }

    public function cetakLaporan(Request $request)
    {
        $filter = $request->validate([
            'jenis' => 'nullable|in:semua,penjualan,penyewaan',
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari'
        ]);
        $filter['jenis'] = $filter['jenis'] ?? 'semua';
        $filter['dari'] = $filter['dari'] ?? now()->startOfMonth()->toDateString();
        $filter['sampai'] = $filter['sampai'] ?? now()->toDateString();
        $dataPesanan = $this->dataLaporan($filter);

        return view('admin.laporan.cetak', [
            'title' => 'Cetak Laporan Transaksi',
            'filter' => $filter,
            'pesanan' => $dataPesanan,
            'pengaturan' => Pengaturan::query()->first(),
            'jumlahTransaksi' => $dataPesanan->count(),
            'totalPendapatan' => $dataPesanan->sum('total'),
        ]);
    }

    private function dataLaporan(array $filter)
    {
        return Pesanan::with('pelanggan')
            ->where('status_pembayaran', 'terverifikasi')
            ->whereDate('created_at', '>=', $filter['dari'])
            ->whereDate('created_at', '<=', $filter['sampai'])
            ->when($filter['jenis'] !== 'semua', fn ($query) => $query->where('jenis', $filter['jenis']))
            ->orderBy('created_at')
            ->get();
    }

    private function buatTitikGrafik($pesanan, $tanggalAwal, $tanggalAkhir, int $maksimumTitik = 31): array
    {
        $tanggalAwal = $tanggalAwal->copy()->startOfDay();
        $tanggalAkhir = $tanggalAkhir->copy()->startOfDay();
        $jumlahHari = max(1, (int) $tanggalAwal->diffInDays($tanggalAkhir) + 1);
        $jarakHari = max(1, (int) ceil($jumlahHari / $maksimumTitik));
        $jumlahTitik = (int) ceil($jumlahHari / $jarakHari);
        $nilaiPerTitik = array_fill(0, $jumlahTitik, 0.0);
        $labelPerTitik = [];

        for ($indeks = 0; $indeks < $jumlahTitik; $indeks++) {
            $awal = $tanggalAwal->copy()->addDays($indeks * $jarakHari);
            $akhir = $awal->copy()->addDays($jarakHari - 1);
            if ($akhir->gt($tanggalAkhir)) {
                $akhir = $tanggalAkhir->copy();
            }

            $labelPerTitik[$indeks] = $jarakHari === 1
                ? $awal->format('d M')
                : $awal->format('d M') . '–' . $akhir->format('d M');
        }

        foreach ($pesanan as $item) {
            $tanggalPesanan = $item->created_at->copy()->startOfDay();
            if ($tanggalPesanan->lt($tanggalAwal) || $tanggalPesanan->gt($tanggalAkhir)) {
                continue;
            }

            $selisihHari = (int) $tanggalAwal->diffInDays($tanggalPesanan);
            $indeks = min($jumlahTitik - 1, intdiv($selisihHari, $jarakHari));
            $nilaiPerTitik[$indeks] += (float) $item->total;
        }

        $maksimum = max(1, ...$nilaiPerTitik);
        $jarakLabel = max(1, (int) ceil(max(0, $jumlahTitik - 1) / 6));
        $titikGrafik = [];

        foreach ($nilaiPerTitik as $indeks => $jumlah) {
            $tanggal = $tanggalAwal->copy()->addDays($indeks * $jarakHari);
            $titikGrafik[] = [
                'x' => round($jumlahTitik === 1 ? 350 : 40 + (620 * $indeks / ($jumlahTitik - 1)), 2),
                'y' => round(198 - (160 * $jumlah / $maksimum), 2),
                'jumlah' => $jumlah,
                'tanggal' => $labelPerTitik[$indeks],
                'label' => $labelPerTitik[$indeks],
                'hari' => $tanggal->format('D'),
                'tampilkan_label' => $indeks === 0 || $indeks === $jumlahTitik - 1 || $indeks % $jarakLabel === 0,
            ];
        }

        return $titikGrafik;
    }

    private function dataProdukGrafik(array $filter = []): array
    {
        $produk = DetailPesanan::query()
            ->select('nama_produk', DB::raw('SUM(jumlah) as jumlah'))
            ->whereHas('pesanan', function ($query) use ($filter) {
                $query->where('status_pembayaran', 'terverifikasi')
                    ->when($filter['dari'] ?? null, fn ($query, $tanggal) => $query->whereDate('created_at', '>=', $tanggal))
                    ->when($filter['sampai'] ?? null, fn ($query, $tanggal) => $query->whereDate('created_at', '<=', $tanggal))
                    ->when(($filter['jenis'] ?? 'semua') !== 'semua', fn ($query) => $query->where('jenis', $filter['jenis']));
            })
            ->groupBy('nama_produk')
            ->orderByDesc('jumlah')
            ->get();

        $total = (int) $produk->sum('jumlah');
        $warna = [
            'var(--admin-chart-color-1)',
            'var(--admin-chart-color-2)',
            'var(--admin-chart-color-3)',
            'var(--admin-chart-color-4)',
            'var(--admin-chart-color-5)',
            'var(--admin-chart-color-6)',
        ];
        $items = $produk->take(5)->map(fn ($item, $indeks) => [
            'nama' => $item->nama_produk,
            'jumlah' => (int) $item->jumlah,
            'warna' => $warna[$indeks],
        ])->values()->all();
        $jumlahLainnya = (int) $produk->slice(5)->sum('jumlah');

        if ($jumlahLainnya > 0) {
            $items[] = [
                'nama' => 'Produk lainnya',
                'jumlah' => $jumlahLainnya,
                'warna' => $warna[5],
            ];
        }

        $batas = 0.0;
        $segmen = [];
        foreach ($items as $indeks => &$item) {
            $awal = $batas;
            $batas = $indeks === count($items) - 1
                ? 100
                : min(100, $awal + ($total > 0 ? 100 * $item['jumlah'] / $total : 0));
            $item['persentase'] = $total > 0 ? round(100 * $item['jumlah'] / $total, 1) : 0;
            $segmen[] = $item['warna'] . ' ' . round($awal, 2) . '% ' . round($batas, 2) . '%';
        }
        unset($item);

        return [
            'items' => $items,
            'total' => $total,
            'gradient' => $segmen ? 'conic-gradient(' . implode(', ', $segmen) . ')' : 'conic-gradient(var(--app-border-soft) 0% 100%)',
        ];
    }

    public function pengaturan()
    {
        $pengaturan = Pengaturan::firstOrCreate([], [
            'nama_toko' => 'Bunga Piknik',
            'email' => 'halo@bungapiknik.com',
            'no_hp' => '0812-0000-0000',
            'alamat' => 'Bandung, Jawa Barat',
            'biaya_pengiriman' => 25000
        ]);

        return view('admin.pengaturan.index', [
            'pengaturan' => $pengaturan,
            'title' => 'Kelola Pengaturan'
        ]);
    }

    public function updatePengaturan(Request $request)
    {
        $validasi = $request->validate([
            'nama_toko' => 'required|string|max:150',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:2000',
            'nama_bank' => 'nullable|string|max:100',
            'nomor_rekening' => 'nullable|string|max:50',
            'atas_nama_rekening' => 'nullable|string|max:150',
            'biaya_pengiriman' => 'required|numeric|min:0|max:99999999',
            'zona_waktu' => 'required|in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura'
        ]);

        $validasi['notifikasi_pesanan'] = $request->boolean('notifikasi_pesanan');
        $validasi['peringatan_stok'] = $request->boolean('peringatan_stok');
        $pengaturan = Pengaturan::first();

        if ($pengaturan) {
            $pengaturan->update($validasi);
        } else {
            Pengaturan::create($validasi);
        }

        return back()->with('success', 'Pengaturan toko berhasil diperbarui.');
    }
}
