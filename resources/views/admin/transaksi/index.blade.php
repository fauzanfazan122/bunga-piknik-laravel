@extends('admin.layouts.app')
@section('page_title', 'Transaksi')
@section('content')
    <div class="mb-4"><h2 class="h4 fw-semibold mb-1">Kelola Transaksi</h2><p class="text-secondary mb-0">Tinjau pesanan dan pembayaran pelanggan.</p></div>
    <div class="card admin-card">
        <form method="GET" action="{{ route('admin.transaksi.index') }}" class="card-body border-bottom">
            <div class="row g-2 align-items-end">
                <div class="col-lg-3"><label class="form-label">Cari pesanan/pelanggan</label><input name="cari" value="{{ $filter['cari'] ?? '' }}" class="form-control" maxlength="100"></div>
                <div class="col-md-4 col-lg-2"><label class="form-label">Status</label><select name="status" class="form-select"><option value="semua">Semua status</option>@foreach (['menunggu_pembayaran'=>'Menunggu pembayaran','diproses'=>'Diproses','dikirim'=>'Dikirim','selesai'=>'Selesai','belum_dimulai'=>'Belum dimulai','sedang_disewa'=>'Sedang disewa','belum_dikembalikan'=>'Belum dikembalikan','sudah_dikembalikan'=>'Sudah dikembalikan','dibatalkan'=>'Dibatalkan'] as $value=>$label)<option value="{{ $value }}" @selected(($filter['status'] ?? 'semua') === $value)>{{ $label }}</option>@endforeach</select></div>
                <div class="col-md-4 col-lg-2"><label class="form-label">Jenis</label><select name="jenis" class="form-select"><option value="semua">Semua jenis</option>@foreach (['penjualan'=>'Penjualan','penyewaan'=>'Penyewaan'] as $value=>$label)<option value="{{ $value }}" @selected(($filter['jenis'] ?? 'semua') === $value)>{{ $label }}</option>@endforeach</select></div>
                <div class="col-md-4 col-lg-2"><label class="form-label">Dari</label><input type="date" name="dari" value="{{ $filter['dari'] ?? '' }}" class="form-control"></div>
                <div class="col-md-4 col-lg-2"><label class="form-label">Sampai</label><input type="date" name="sampai" value="{{ $filter['sampai'] ?? '' }}" class="form-control"></div>
                <div class="col-md-4 col-lg-1 d-grid"><button class="btn btn-primary">Filter</button></div>
            </div>
        </form>
        <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th class="ps-3">Kode</th><th>Pelanggan</th><th>Tanggal</th><th>Jenis</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
            @forelse ($pesanan as $item)
                @php($labelStatus = ['menunggu_pembayaran' => 'Menunggu pembayaran', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'belum_dimulai' => 'Belum dimulai', 'sedang_disewa' => 'Sedang disewa', 'belum_dikembalikan' => 'Belum dikembalikan', 'sudah_dikembalikan' => 'Sudah dikembalikan', 'dibatalkan' => 'Dibatalkan'])
                <tr><td class="ps-3 fw-semibold">{{ $item->kode }}</td><td>{{ $item->pelanggan?->nama ?? '-' }}</td><td>{{ $item->created_at->format('d M Y') }}</td><td>{{ ucfirst($item->jenis) }}@if($item->jenis === 'penyewaan')<div class="small text-secondary mt-1">{{ $item->tanggal_sewa?->format('d M Y') ?? '-' }} – {{ $item->tanggal_pengembalian?->format('d M Y') ?? '-' }}</div>@endif</td><td>{{ $item->status === 'menunggu_pembayaran' && $item->metode_pengiriman === 'diantar' && $item->status_pengantaran === 'menunggu_konfirmasi' ? 'Menunggu ongkir' : 'Rp ' . number_format($item->total, 0, ',', '.') }}</td><td><span class="badge text-bg-{{ $item->status_pembayaran === 'terverifikasi' ? 'success' : ($item->status_pembayaran === 'ditolak' ? 'danger' : 'warning') }}">{{ ucwords(str_replace('_', ' ', $item->status_pembayaran)) }}</span></td><td><span class="badge text-bg-{{ in_array($item->status, ['sudah_dikembalikan', 'selesai'], true) ? 'success' : (in_array($item->status, ['belum_dikembalikan', 'dibatalkan'], true) ? 'danger' : 'primary') }}">{{ $labelStatus[$item->status] ?? $item->status }}</span>@if($item->jenis === 'penyewaan' && $item->denda_keterlambatan > 0)<div class="small text-danger mt-1">Denda: Rp {{ number_format($item->denda_keterlambatan, 0, ',', '.') }}</div>@endif</td><td><a href="{{ route('admin.transaksi.show', $item->id) }}" class="btn btn-sm btn-outline-primary" aria-label="Detail {{ $item->kode }}"><i class="bi bi-eye"></i></a></td></tr>
            @empty<tr><td colspan="8" class="text-center text-secondary py-4">Belum ada transaksi yang sesuai.</td></tr>@endforelse
        </tbody></table></div>
        @include('admin.partials.pagination', ['items' => $pesanan, 'label' => 'transaksi'])
    </div>
@endsection
