@extends('admin.layouts.app')
@section('page_title', 'Laporan')
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4"><div><h2 class="h4 fw-semibold mb-1">Laporan</h2><p class="text-secondary mb-0">Ringkasan pesanan dengan pembayaran terverifikasi.</p></div><a class="btn btn-primary" href="{{ route('admin.laporan.cetak', request()->query()) }}" target="_blank" rel="noopener"><i class="bi bi-printer me-2"></i>Cetak / Simpan PDF</a></div>
    <form method="GET" action="{{ route('admin.laporan.index') }}" class="card admin-card mb-3"><div class="card-body"><div class="row g-3 align-items-end"><div class="col-md-4"><label class="form-label">Jenis</label><select name="jenis" class="form-select"><option value="semua" @selected($filter['jenis']==='semua')>Semua</option><option value="penjualan" @selected($filter['jenis']==='penjualan')>Penjualan</option><option value="penyewaan" @selected($filter['jenis']==='penyewaan')>Penyewaan</option></select></div><div class="col-md-3"><label class="form-label">Dari tanggal</label><input type="date" name="dari" value="{{ $filter['dari'] }}" class="form-control"></div><div class="col-md-3"><label class="form-label">Sampai tanggal</label><input type="date" name="sampai" value="{{ $filter['sampai'] }}" class="form-control"></div><div class="col-md-2"><button class="btn btn-outline-primary w-100">Tampilkan</button></div></div></div></form>
    <div class="row g-3 mb-3"><div class="col-sm-6 col-xl-3"><div class="card admin-card h-100"><div class="card-body"><div class="text-secondary">Pendapatan</div><div class="fs-4 fw-semibold">Rp {{ number_format($totalPendapatan,0,',','.') }}</div></div></div></div><div class="col-sm-6 col-xl-3"><div class="card admin-card h-100"><div class="card-body"><div class="text-secondary">Transaksi</div><div class="fs-4 fw-semibold">{{ $jumlahTransaksi }}</div></div></div></div><div class="col-sm-6 col-xl-3"><div class="card admin-card h-100"><div class="card-body"><div class="text-secondary">Penjualan / Penyewaan</div><div class="fs-4 fw-semibold">{{ $jumlahPenjualan }} / {{ $jumlahPenyewaan }}</div></div></div></div><div class="col-sm-6 col-xl-3"><div class="card admin-card h-100"><div class="card-body"><div class="text-secondary">Rata-rata transaksi</div><div class="fs-4 fw-semibold">Rp {{ number_format($rataRataPesanan,0,',','.') }}</div></div></div></div></div>
    <div class="row g-3 mb-3">
        <div class="col-xl-8">
            @include('admin.partials.grafik-line', [
                'judul' => 'Pendapatan terverifikasi',
                'deskripsi' => \Illuminate\Support\Carbon::parse($filter['dari'])->format('d M Y') . ' – ' . \Illuminate\Support\Carbon::parse($filter['sampai'])->format('d M Y'),
                'nilaiGrafik' => $totalPendapatan,
                'titikGrafik' => $titikGrafik,
            ])
        </div>
        <div class="col-xl-4">
            <section class="card admin-card h-100">
                <div class="card-header py-3 fw-semibold">Produk terlaris pada periode ini</div>
                <div class="card-body"><div class="small text-secondary mb-3">{{ $totalProdukGrafik }} item dari transaksi terverifikasi</div>@include('admin.partials.grafik-pie')</div>
            </section>
        </div>
    </div>
    <div class="card admin-card"><div class="card-header py-3 fw-semibold">Rincian per hari</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th class="ps-3">Tanggal</th><th>Transaksi</th><th>Penjualan</th><th>Penyewaan</th><th>Total</th></tr></thead><tbody>@forelse ($rincian as $baris)<tr><td class="ps-3">{{ \Illuminate\Support\Carbon::parse($baris['tanggal'])->format('d M Y') }}</td><td>{{ $baris['jumlah'] }}</td><td>Rp {{ number_format($baris['penjualan'],0,',','.') }}</td><td>Rp {{ number_format($baris['penyewaan'],0,',','.') }}</td><td class="fw-semibold">Rp {{ number_format($baris['total'],0,',','.') }}</td></tr>@empty<tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada transaksi terverifikasi dalam periode ini.</td></tr>@endforelse</tbody></table></div>@include('admin.partials.pagination', ['items' => $rincian, 'label' => 'hari'])</div>
@endsection
