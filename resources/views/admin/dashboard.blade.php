@extends('admin.layouts.app')
@section('page_title', 'Dashboard')
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h4 fw-semibold mb-1">Ringkasan Dashboard</h2>
            <p class="text-secondary mb-0">Aktivitas toko Bunga Piknik.</p>
        </div>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-primary"><i class="bi bi-bar-chart-line me-2"></i>Lihat
            laporan</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach ([['Total Produk', $jumlahProduk, 'bi-box-seam'], ['Pelanggan', $jumlahPelanggan, 'bi-people'], ['Pesanan Menunggu', $pesananBaru, 'bi-receipt'], ['Pendapatan Terverifikasi', 'Rp ' . number_format($pendapatan, 0, ',', '.'), 'bi-wallet2']] as [$label, $nilai, $ikon])
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card admin-card h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary">{{ $label }}</div>
                            <div class="fs-4 fw-semibold">{{ $nilai }}</div>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary"><i class="bi {{ $ikon }}"></i></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-8">
            @include('admin.partials.grafik-line', [
                'judul' => 'Pendapatan terverifikasi',
                'deskripsi' => '7 hari terakhir',
                'nilaiGrafik' => $nilaiGrafik,
                'titikGrafik' => $titikGrafik,
            ])
        </div>
        <div class="col-xl-4">
            <section class="card admin-card h-100">
                <div class="card-header py-3 fw-semibold">Produk terlaris</div>
                <div class="card-body">
                    @include('admin.partials.grafik-pie')
                </div>
            </section>
        </div>
    </div>

    <section class="card admin-card">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <div class="fw-semibold">Pesanan terbaru</div><a href="{{ route('admin.transaksi.index') }}"
                class="btn btn-sm btn-outline-primary">Lihat semua</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Kode</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesananTerbaru as $pesanan)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $pesanan->kode }}</td>
                            <td>{{ $pesanan->pelanggan?->nama ?? '-' }}</td>
                            <td>{{ $pesanan->created_at->format('d M Y') }}</td>
                            <td>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $pesanan->status)) }}</td>
                            <td><a href="{{ route('admin.transaksi.show', $pesanan->id) }}"
                                    class="btn btn-sm btn-outline-primary" aria-label="Lihat pesanan">Detail</a></td>
                    </tr>@empty<tr>
                            <td colspan="6" class="text-center text-secondary py-4">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="card admin-card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
            <div class="fw-semibold">10 ulasan terbaru</div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th class="ps-3">Pelanggan</th><th>Pesanan</th><th>Penilaian</th><th>Pesan</th><th>Tanggal</th></tr></thead>
                <tbody>
                    @forelse ($ulasanTerbaru as $ulasan)
                        <tr>
                            <td class="ps-3">{{ $ulasan->pesanan?->pelanggan?->nama ?? '-' }}</td>
                            <td><a href="{{ route('admin.transaksi.show', $ulasan->pesanan_id) }}">{{ $ulasan->pesanan?->kode ?? '-' }}</a></td>
                            <td class="text-warning text-nowrap" aria-label="{{ $ulasan->bintang }} dari 5 bintang">
                                @for ($bintang = 1; $bintang <= 5; $bintang++)<i class="bi {{ $bintang <= $ulasan->bintang ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
                            </td>
                            <td class="ulasan-tabel-pesan">{{ $ulasan->pesan }}</td>
                            <td class="text-nowrap">{{ $ulasan->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada ulasan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
