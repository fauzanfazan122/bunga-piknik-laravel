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
            <section class="card admin-card h-100">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <div>
                        <h3 class="h6 fw-semibold mb-1">Pendapatan terverifikasi</h3><span class="small text-secondary">7
                            hari terakhir</span>
                    </div><span class="small fw-semibold">Rp
                        {{ number_format(collect($titikGrafik)->sum('jumlah'), 0, ',', '.') }}</span>
                </div>
                <div class="card-body">
                    @php($titikSvg = collect($titikGrafik)->map(fn($titik) => $titik['x'] . ',' . $titik['y'])->implode(' '))
                    <div class="admin-chart">
                        <svg class="admin-line-chart" viewBox="0 0 700 230" role="img"
                            aria-labelledby="judulGrafik deskripsiGrafik" preserveAspectRatio="none">
                            <title id="judulGrafik">Grafik garis pendapatan tujuh hari</title>
                            <desc id="deskripsiGrafik">Pendapatan terverifikasi setiap hari selama tujuh hari terakhir.
                            </desc>
                            <defs>
                                <linearGradient id="areaPendapatan" x1="0" x2="0" y1="0"
                                    y2="1">
                                    <stop offset="0%" stop-color="var(--app-primary)" stop-opacity="0.28"></stop>
                                    <stop offset="100%" stop-color="var(--app-primary)" stop-opacity="0.01"></stop>
                                </linearGradient>
                            </defs>
                            <g class="admin-chart-grid">
                                @foreach ([38, 78, 118, 158, 198] as $posisiY)
                                    <line x1="40" y1="{{ $posisiY }}" x2="660" y2="{{ $posisiY }}">
                                    </line>
                                @endforeach
                            </g>
                            <polygon class="admin-chart-area" points="{{ $titikSvg }} 660,198 40,198"></polygon>
                            <polyline class="admin-chart-line" pathLength="1000" points="{{ $titikSvg }}"></polyline>
                            @foreach ($titikGrafik as $titik)
                                <circle class="admin-chart-point" cx="{{ $titik['x'] }}" cy="{{ $titik['y'] }}" r="4">
                                    <title>{{ $titik['tanggal'] }}: Rp {{ number_format($titik['jumlah'], 0, ',', '.') }}
                                    </title>
                                </circle>
                            @endforeach
                        </svg>
                        <div class="admin-chart-labels">
                            @foreach ($titikGrafik as $titik)
                                <span
                                    title="{{ $titik['tanggal'] }}">{{ ['Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab', 'Sun' => 'Min'][$titik['hari']] ?? $titik['hari'] }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="card admin-card h-100">
                <div class="card-header py-3 fw-semibold">Produk terlaris</div>
                <div class="list-group list-group-flush">
                    @forelse ($produkTerlaris as $item)
                        <div class="list-group-item d-flex justify-content-between">
                            <span>{{ $item->nama_produk }}</span><span
                            class="badge text-bg-primary">{{ $item->total_terjual }}</span></div>@empty<div
                            class="p-3 text-secondary">Belum ada produk terjual.</div>
                    @endforelse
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
@endsection
