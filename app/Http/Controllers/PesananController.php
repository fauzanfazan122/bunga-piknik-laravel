<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'status' => 'nullable|in:semua,menunggu_pembayaran,diproses,dikirim,selesai,belum_dimulai,sedang_disewa,belum_dikembalikan,sudah_dikembalikan,dibatalkan'
        ]);

        $pesanan = Pesanan::where('user_id', $request->user()->id)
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
            ->with('detail.produk')
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $jumlahPerStatus = Pesanan::where('user_id', $request->user()->id)
            ->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        foreach (['diproses', 'dikirim', 'selesai'] as $statusPenjualan) {
            $jumlahPerStatus->put($statusPenjualan, Pesanan::where('user_id', $request->user()->id)
                ->where('jenis', 'penjualan')->where('status', $statusPenjualan)->count());
        }

        $jumlahPerStatus->put('belum_dimulai', Pesanan::where('user_id', $request->user()->id)
            ->where('jenis', 'penyewaan')->where('status', 'belum_dimulai')->count());
        $jumlahPerStatus->put('sedang_disewa', Pesanan::where('user_id', $request->user()->id)
            ->where('jenis', 'penyewaan')->whereIn('status', ['sedang_disewa', 'diproses', 'dikirim'])
            ->where(function ($query) {
                $query->whereNull('tanggal_pengembalian')->orWhereDate('tanggal_pengembalian', '>', today()->toDateString());
            })->count());
        $jumlahPerStatus->put('belum_dikembalikan', Pesanan::where('user_id', $request->user()->id)
            ->where('jenis', 'penyewaan')->where(function ($query) {
                $query->where('status', 'belum_dikembalikan')
                    ->orWhere(function ($query) {
                        $query->whereIn('status', ['sedang_disewa', 'diproses', 'dikirim'])
                            ->whereDate('tanggal_pengembalian', '<=', today()->toDateString());
                    });
            })->count());
        $jumlahPerStatus->put('sudah_dikembalikan', Pesanan::where('user_id', $request->user()->id)
            ->where('jenis', 'penyewaan')->where(function ($query) {
                $query->where('status', 'sudah_dikembalikan')
                    ->orWhere('status', 'selesai');
            })->count());

        return view('user.riwayat', [
            'pesanan' => $pesanan,
            'statusAktif' => $filter['status'] ?? 'semua',
            'jumlahSemua' => $jumlahPerStatus->sum(),
            'jumlahPerStatus' => $jumlahPerStatus,
            'title' => 'Riwayat Pesanan'
        ]);
    }

    public function show(Request $request, $id)
    {
        $pesanan = Pesanan::where('user_id', $request->user()->id)
            ->with(['detail.produk', 'ulasan'])
            ->findOrFail($id);

        return view('user.pesanan.show', [
            'pesanan' => $pesanan,
            'pengaturan' => Pengaturan::first(),
            'title' => 'Detail Pesanan ' . $pesanan->kode
        ]);
    }

    public function simpanUlasan(Request $request, $id)
    {
        $validasi = $request->validate([
            'bintang' => 'required|integer|between:1,5',
            'pesan' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($request, $id, $validasi) {
            $pesanan = Pesanan::where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($id);

            abort_unless($pesanan->bisa_diulas, 403, 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');

            $pesanan->ulasan()->updateOrCreate([], [
                'bintang' => $validasi['bintang'],
                'pesan' => $validasi['pesan'],
            ]);
        });

        return back()->with('success', 'Ulasan pesanan berhasil disimpan.');
    }

    public function hapusRiwayat(Request $request, $id)
    {
        $filePesanan = DB::transaction(function () use ($request, $id) {
            $pesanan = Pesanan::where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($id);

            if (!$pesanan->bisa_dihapus_riwayat) {
                return null;
            }

            $filePesanan = array_filter([
                $pesanan->ktp_path,
                $pesanan->bukti_pembayaran_path,
            ]);

            $pesanan->delete();

            return $filePesanan;
        });

        if ($filePesanan === null) {
            return back()->with('error', 'Riwayat hanya dapat dihapus setelah pesanan selesai, dikembalikan, atau dibatalkan.');
        }

        if (!empty($filePesanan)) {
            Storage::disk('local')->delete($filePesanan);
        }

        return redirect()->route('riwayat')->with('success', 'Riwayat pesanan berhasil dihapus.');
    }

    public function buat(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('produk')->with('error', 'Keranjang Anda masih kosong.');
        }

        $jenisCart = array_unique(array_map(fn ($item) => $item['jenis'] ?? '', $cart));

        if (count($jenisCart) !== 1 || !in_array(reset($jenisCart), ['penjualan', 'penyewaan'], true)) {
            return redirect()->route('keranjang.index')->with('error', 'Isi keranjang tidak valid. Silakan periksa kembali.');
        }

        $jenis = reset($jenisCart);
        $aturan = [
            'nama_penerima' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:2000',
            'catatan' => 'nullable|string|max:1000',
            'metode_pengiriman' => 'required|in:ambil_sendiri,diantar'
        ];

        if ($jenis === 'penyewaan') {
            $aturan['tanggal_sewa'] = 'required|date|after_or_equal:today';
            $aturan['lama_sewa'] = 'required|integer|min:1|max:30';
            $aturan['ktp'] = 'required|image|mimes:jpg,jpeg,png|max:5120';
        }

        $validasi = $request->validate($aturan, [
            'nama_penerima.required' => 'Nama penerima harus diisi.',
            'no_hp.required' => 'Nomor telepon harus diisi.',
            'alamat.required' => 'Alamat lengkap harus diisi.',
            'metode_pengiriman.required' => 'Pilih metode pengiriman.',
            'tanggal_sewa.required' => 'Tanggal sewa harus dipilih.',
            'tanggal_sewa.after_or_equal' => 'Tanggal sewa tidak boleh sebelum hari ini.',
            'lama_sewa.required' => 'Lama sewa harus diisi.',
            'lama_sewa.min' => 'Lama sewa minimal satu hari.',
            'ktp.required' => 'Unggah foto KTP untuk pesanan sewa.',
            'ktp.image' => 'File KTP harus berupa gambar.',
            'ktp.mimes' => 'File KTP harus berformat JPG atau PNG.',
            'ktp.max' => 'Ukuran file KTP maksimal 5 MB.'
        ]);

        $cartProduk = Produk::whereIn('id', array_keys($cart))->get()->keyBy('id');

        if ($cartProduk->count() !== count($cart)) {
            return redirect()->route('keranjang.index')->with('error', 'Ada produk yang sudah tidak tersedia. Periksa kembali keranjang Anda.');
        }

        $tanggalSewa = $jenis === 'penyewaan' ? Carbon::parse($validasi['tanggal_sewa'])->startOfDay() : null;
        $tanggalKembali = $tanggalSewa ? $tanggalSewa->copy()->addDays((int) $validasi['lama_sewa']) : null;
        $biayaPengiriman = 0;
        $statusPengantaran = $validasi['metode_pengiriman'] === 'diantar'
            ? 'menunggu_konfirmasi'
            : 'tidak_berlaku';
        $ktpPath = null;

        if ($jenis === 'penyewaan') {
            $ktpPath = $request->file('ktp')->store('dokumen-ktp', 'local');
        }

        try {
            $pesanan = DB::transaction(function () use ($request, $validasi, $cart, $cartProduk, $jenis, $tanggalSewa, $tanggalKembali, $biayaPengiriman, $statusPengantaran, $ktpPath) {
                $subtotal = 0;
                $barisPesanan = [];

                foreach ($cart as $id => $item) {
                    $produk = Produk::whereKey($id)->lockForUpdate()->first();
                    $jumlah = (int) ($item['jumlah'] ?? 0);

                    if (!$produk || $jumlah < 1 || mb_strtolower($produk->jenis) !== $jenis) {
                        throw ValidationException::withMessages([
                            'keranjang' => 'Ada produk yang berubah atau tidak tersedia. Periksa kembali keranjang Anda.'
                        ]);
                    }

                    if ($jumlah > $produk->stock) {
                        throw ValidationException::withMessages([
                            'keranjang' => 'Stok ' . $produk->nama . ' tidak mencukupi.'
                        ]);
                    }

                    if ($jenis === 'penyewaan') {
                        $sudahDisewa = DetailPesanan::where('produk_id', $produk->id)
                            ->whereHas('pesanan', function ($query) use ($tanggalSewa, $tanggalKembali) {
                                $query->where('jenis', 'penyewaan')
                                    ->whereNotIn('status', ['dibatalkan', 'sudah_dikembalikan', 'selesai'])
                                ->where(function ($query) use ($tanggalSewa, $tanggalKembali) {
                                    $query->where(function ($query) use ($tanggalSewa, $tanggalKembali) {
                                        $query->whereDate('tanggal_sewa', '<', $tanggalKembali)
                                            ->whereDate('tanggal_pengembalian', '>=', $tanggalSewa);
                                    })->orWhere(function ($query) {
                                        $query->where('status_pembayaran', 'terverifikasi')
                                            ->whereDate('tanggal_pengembalian', '<', today());
                                    });
                                });
                            })
                            ->sum('jumlah');

                        if ($sudahDisewa + $jumlah > $produk->stock) {
                            throw ValidationException::withMessages([
                                'tanggal_sewa' => 'Stok ' . $produk->nama . ' tidak tersedia pada rentang tanggal tersebut.'
                            ]);
                        }
                    } else {
                        $produk->stock -= $jumlah;
                        $produk->save();
                    }

                    $harga = (float) $produk->harga;
                    $jumlahHari = $jenis === 'penyewaan' ? (int) $validasi['lama_sewa'] : 1;
                    $barisSubtotal = $harga * $jumlah * $jumlahHari;
                    $subtotal += $barisSubtotal;
                    $barisPesanan[] = [
                        'produk_id' => $produk->id,
                        'nama_produk' => $produk->nama,
                        'harga' => $harga,
                        'jumlah' => $jumlah,
                        'subtotal' => $barisSubtotal
                    ];
                }

                $pesanan = Pesanan::create([
                    'kode' => 'BP-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                    'user_id' => $request->user()->id,
                    'jenis' => $jenis,
                    'status' => 'menunggu_pembayaran',
                    'status_pembayaran' => 'belum_dibayar',
                    'nama_penerima' => $validasi['nama_penerima'],
                    'no_hp' => $validasi['no_hp'],
                    'alamat' => $validasi['alamat'],
                    'catatan' => $validasi['catatan'] ?? null,
                    'metode_pengiriman' => $validasi['metode_pengiriman'],
                    'status_pengantaran' => $statusPengantaran,
                    'biaya_pengiriman' => $biayaPengiriman,
                    'subtotal' => $subtotal,
                    'total' => $subtotal + $biayaPengiriman,
                    'lama_sewa' => $jenis === 'penyewaan' ? $validasi['lama_sewa'] : null,
                    'tanggal_sewa' => $tanggalSewa,
                    'tanggal_pengembalian' => $tanggalKembali,
                    'ktp_path' => $ktpPath
                ]);

                $pesanan->detail()->createMany($barisPesanan);

                return $pesanan;
            });
        } catch (Throwable $error) {
            if ($ktpPath) {
                Storage::disk('local')->delete($ktpPath);
            }

            throw $error;
        }

        $request->session()->forget('cart');

        $pesanBerhasil = $statusPengantaran === 'menunggu_konfirmasi'
            ? 'Permintaan pesanan berhasil dibuat. Tunggu admin mengirimkan penawaran biaya antar sebelum melakukan pembayaran.'
            : 'Pesanan berhasil dibuat. Silakan lakukan pembayaran dan unggah bukti transfer.';

        return redirect()->route('pesanan.show', $pesanan->id)->with('success', $pesanBerhasil);
    }

    public function setujuiOngkir(Request $request, $id)
    {
        $disetujui = DB::transaction(function () use ($id, $request) {
            $pesanan = Pesanan::where('user_id', $request->user()->id)->whereKey($id)->lockForUpdate()->firstOrFail();

            if ($pesanan->status !== 'menunggu_pembayaran'
                || $pesanan->metode_pengiriman !== 'diantar'
                || $pesanan->status_pengantaran !== 'ditawarkan') {
                return false;
            }

            $pesanan->status_pengantaran = 'disetujui';
            $pesanan->save();
            return true;
        });

        if (!$disetujui) {
            return back()->with('error', 'Penawaran biaya antar tidak tersedia untuk disetujui.');
        }

        return back()->with('success', 'Biaya antar disetujui. Silakan lakukan pembayaran sesuai total pesanan.');
    }

    public function batal(Request $request, $id)
    {
        $pesanan = Pesanan::where('user_id', $request->user()->id)->findOrFail($id);

        if ($pesanan->status !== 'menunggu_pembayaran' || $pesanan->status_pembayaran === 'terverifikasi') {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan.');
        }

        $berhasil = DB::transaction(function () use ($pesanan) {
            $pesanan = Pesanan::whereKey($pesanan->id)->lockForUpdate()->first();

            if (!$pesanan || $pesanan->status !== 'menunggu_pembayaran' || $pesanan->status_pembayaran === 'terverifikasi') {
                return false;
            }

            if ($pesanan->jenis === 'penjualan') {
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

            $pesanan->status = 'dibatalkan';
            $pesanan->save();
            return true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan.');
        }

        return redirect()->route('pesanan.show', $id)->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function kirimBukti(Request $request, $id)
    {
        $pesanan = Pesanan::where('user_id', $request->user()->id)->findOrFail($id);

        if ($pesanan->status !== 'menunggu_pembayaran' || $pesanan->status_pembayaran === 'terverifikasi') {
            return back()->with('error', 'Pesanan ini tidak menerima bukti pembayaran.');
        }

        if ($pesanan->metode_pengiriman === 'diantar' && $pesanan->status_pengantaran !== 'disetujui') {
            return back()->with('error', 'Setujui penawaran biaya antar terlebih dahulu sebelum membayar.');
        }

        $validasi = $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ], [
            'bukti_pembayaran.required' => 'Pilih file bukti pembayaran.',
            'bukti_pembayaran.mimes' => 'Bukti pembayaran harus berupa JPG, PNG, atau PDF.',
            'bukti_pembayaran.max' => 'Ukuran file maksimal 2 MB.'
        ]);

        $pathLama = $pesanan->bukti_pembayaran_path;
        $pathBaru = $validasi['bukti_pembayaran']->store('bukti-pembayaran', 'local');

        $pesanan->bukti_pembayaran_path = $pathBaru;
        $pesanan->bukti_dikirim_pada = now();
        $pesanan->status_pembayaran = 'menunggu_verifikasi';
        $pesanan->save();

        if ($pathLama) {
            Storage::disk('local')->delete($pathLama);
        }

        return back()->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.');
    }

    public function lihatBukti(Request $request, $id)
    {
        $pesanan = Pesanan::where('user_id', $request->user()->id)->findOrFail($id);
        abort_unless($pesanan->bukti_pembayaran_path, 404);

        return $this->tampilkanFilePrivat($pesanan->bukti_pembayaran_path, 'bukti-pembayaran');
    }

    public function lihatKtp(Request $request, $id)
    {
        $pesanan = Pesanan::where('user_id', $request->user()->id)->findOrFail($id);
        abort_unless($pesanan->ktp_path, 404);

        return $this->tampilkanFilePrivat($pesanan->ktp_path, 'dokumen-ktp');
    }

    private function tampilkanFilePrivat(string $path, string $folder)
    {
        $disk = Storage::disk('local');
        abort_unless($path === $folder . '/' . basename($path), 404);
        abort_unless($disk->exists($path), 404);

        return response()->file($disk->path($path), [
            'Content-Type' => $disk->mimeType($path) ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
