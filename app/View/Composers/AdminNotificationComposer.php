<?php

namespace App\View\Composers;

use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\View\View;

class AdminNotificationComposer
{
    public function compose(View $view): void
    {
        $pengaturan = Pengaturan::query()->first(['notifikasi_pesanan', 'peringatan_stok']);
        $notifikasi = collect();
        $jumlahPesanan = 0;
        $jumlahStok = 0;

        if ($pengaturan?->notifikasi_pesanan ?? true) {
            $pesananPerluTindakan = Pesanan::query()
                ->where('status', '!=', 'dibatalkan')
                ->where(function ($query) {
                    $query->where('status_pengantaran', 'menunggu_konfirmasi')
                        ->orWhere('status_pembayaran', 'menunggu_verifikasi');
                });

            $jumlahPesanan = (clone $pesananPerluTindakan)->count();

            $notifikasi = $notifikasi->concat(
                $pesananPerluTindakan->latest()->take(5)
                    ->get(['id', 'kode', 'status_pengantaran', 'status_pembayaran', 'created_at'])
                    ->map(fn (Pesanan $pesanan) => [
                        'ikon' => $pesanan->status_pengantaran === 'menunggu_konfirmasi' ? 'bi-truck' : 'bi-credit-card-2-front',
                        'judul' => $pesanan->status_pengantaran === 'menunggu_konfirmasi'
                            ? 'Menunggu tarif pengantaran'
                            : 'Menunggu verifikasi pembayaran',
                        'deskripsi' => $pesanan->kode . ' - ' . $pesanan->created_at->format('d M Y, H:i'),
                        'url' => route('admin.transaksi.show', $pesanan->id),
                    ])
            );
        }

        if ($pengaturan?->peringatan_stok ?? true) {
            $produkStokRendah = Produk::query()->where('stock', '<=', 5);
            $jumlahStok = (clone $produkStokRendah)->count();

            $notifikasi = $notifikasi->concat(
                $produkStokRendah->orderBy('stock')->take(5)->get(['nama', 'stock'])
                    ->map(fn (Produk $produk) => [
                        'ikon' => $produk->stock > 0 ? 'bi-box-seam' : 'bi-exclamation-triangle',
                        'judul' => $produk->stock > 0 ? 'Stok produk menipis' : 'Stok produk habis',
                        'deskripsi' => $produk->nama . ' - sisa ' . $produk->stock,
                        'url' => route('admin.produk.index', ['cari' => $produk->nama]),
                    ])
            );
        }

        $view->with([
            'adminNotifications' => $notifikasi->take(10),
            'adminNotificationsCount' => $jumlahPesanan + $jumlahStok,
        ]);
    }
}
