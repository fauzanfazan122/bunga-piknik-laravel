@extends('user.layouts.app')
@section('content')
    @php($labelStatus = ['menunggu_pembayaran' => 'Menunggu Pembayaran', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'belum_dimulai' => 'Belum dimulai', 'sedang_disewa' => 'Sedang disewa', 'belum_dikembalikan' => 'Belum dikembalikan', 'sudah_dikembalikan' => 'Sudah dikembalikan', 'dibatalkan' => 'Dibatalkan'])
    @php($kelasStatus = ['menunggu_pembayaran' => 'text-bg-warning', 'diproses' => 'text-bg-info', 'dikirim' => 'text-bg-primary', 'selesai' => 'text-bg-success', 'dibatalkan' => 'text-bg-danger'])
    @php($kelasStatusSewa = ['menunggu_pembayaran' => 'text-bg-warning', 'belum_dimulai' => 'text-bg-secondary', 'sedang_disewa' => 'text-bg-primary', 'belum_dikembalikan' => 'text-bg-danger', 'sudah_dikembalikan' => 'text-bg-success', 'dibatalkan' => 'text-bg-danger'])
    <nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb"><li class="breadcrumb-item"><a class="text-decoration-none text-body" href="{{ route('home') }}">Beranda</a></li><li class="breadcrumb-item active" aria-current="page">Riwayat Pesanan</li></ol></nav>
    <h1 class="h2 fw-bold mb-2">Riwayat Pesanan</h1><p class="text-secondary mb-4">Pantau status pesanan dan lihat detail transaksi Anda.</p>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    <nav class="nav nav-pills flex-nowrap gap-2 overflow-auto pb-2 mb-4" aria-label="Filter status pesanan">
        @foreach (['semua' => 'Semua', 'menunggu_pembayaran' => 'Menunggu', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'belum_dimulai' => 'Belum dimulai', 'sedang_disewa' => 'Sedang disewa', 'belum_dikembalikan' => 'Belum dikembalikan', 'sudah_dikembalikan' => 'Sudah dikembalikan', 'dibatalkan' => 'Dibatalkan'] as $status => $label)
            <a href="{{ route('riwayat', ['status' => $status]) }}" class="nav-link rounded-pill text-nowrap {{ $statusAktif === $status ? 'active' : 'text-body bg-white' }}">{{ $label }} <span class="badge {{ $statusAktif === $status ? 'text-bg-light text-primary' : 'bg-secondary-subtle text-secondary' }} ms-1">{{ $status === 'semua' ? $jumlahSemua : ($jumlahPerStatus[$status] ?? 0) }}</span></a>
        @endforeach
    </nav>
    <div class="d-flex flex-column gap-3">
        @forelse ($pesanan as $itemPesanan)
            @php($itemPertama = $itemPesanan->detail->first())
            @php($statusOngkir = $itemPesanan->status !== 'dibatalkan' && $itemPesanan->status === 'menunggu_pembayaran' ? ($itemPesanan->status_pengantaran === 'menunggu_konfirmasi' ? 'Menunggu konfirmasi ongkir' : ($itemPesanan->status_pengantaran === 'ditawarkan' ? 'Menunggu persetujuan ongkir' : null)) : null)
            <article class="card shadow-sm"><div class="card-body p-3 p-md-4">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-2 border-bottom pb-3 mb-3"><div><strong>{{ $itemPesanan->kode }}</strong><span class="text-secondary mx-2">·</span><span class="text-secondary">{{ $itemPesanan->created_at->format('d M Y, H:i') }}</span><div class="small text-secondary mt-1">{{ $itemPesanan->jenis === 'penyewaan' ? 'Penyewaan' : 'Pembelian' }}</div></div><div class="d-flex flex-wrap gap-2 align-self-md-start"><span class="badge {{ $statusOngkir ? 'text-bg-warning' : ($itemPesanan->jenis === 'penyewaan' ? ($kelasStatusSewa[$itemPesanan->status] ?? 'text-bg-secondary') : ($kelasStatus[$itemPesanan->status] ?? 'text-bg-secondary')) }}">{{ $statusOngkir ?? ($itemPesanan->jenis === 'penyewaan' ? $itemPesanan->status_penyewaan_label : ($labelStatus[$itemPesanan->status] ?? $itemPesanan->status)) }}</span></div></div>
                @if ($itemPertama)<div class="d-flex flex-column flex-md-row align-items-md-center gap-3">
                    @if ($itemPertama->produk?->gambar)<img src="{{ asset('storage/' . $itemPertama->produk->gambar) }}" alt="{{ $itemPertama->nama_produk }}" class="order-product-image rounded-3">@else<div class="order-product-image rounded-3 bg-primary-subtle text-primary d-grid place-items-center"><i class="bi bi-flower1 fs-1"></i></div>@endif
                    <div class="flex-grow-1"><h2 class="h5 fw-semibold mb-1">{{ $itemPertama->nama_produk }}</h2><div class="text-secondary">{{ $itemPertama->jumlah }} item × Rp {{ number_format($itemPertama->harga,0,',','.') }}</div>@if ($itemPesanan->detail->count()>1)<div class="small text-secondary">dan {{ $itemPesanan->detail->count()-1 }} produk lainnya</div>@endif @if ($itemPesanan->jenis==='penyewaan')<div class="small text-secondary mt-1">{{ $itemPesanan->tanggal_sewa?->format('d M Y') }} – {{ $itemPesanan->tanggal_pengembalian?->format('d M Y') }} · {{ $itemPesanan->lama_sewa }} hari</div>@endif<div class="small text-secondary mt-2">{{ $statusOngkir ? 'Subtotal sementara' : 'Total pembayaran' }}</div><strong>Rp {{ number_format($statusOngkir ? $itemPesanan->subtotal : $itemPesanan->total,0,',','.') }}</strong></div>
                    <a href="{{ route('pesanan.show',$itemPesanan->id) }}" class="btn {{ $itemPesanan->status === 'menunggu_pembayaran' ? 'btn-primary' : 'btn-outline-primary' }}">{{ $statusOngkir ? 'Tinjau Ongkir' : ($itemPesanan->status === 'menunggu_pembayaran' ? 'Lihat Pesanan' : 'Lihat Detail') }}</a>
                    @if ($itemPesanan->bisa_dihapus_riwayat)
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapusPesanan{{ $itemPesanan->id }}" aria-label="Hapus riwayat {{ $itemPesanan->kode }}"><i class="bi bi-trash me-1"></i>Hapus</button>
                    @endif
                </div>@endif
            </div></article>
            @if ($itemPesanan->bisa_dihapus_riwayat)
                <div class="modal fade" id="modalHapusPesanan{{ $itemPesanan->id }}" tabindex="-1" aria-labelledby="judulModalHapusPesanan{{ $itemPesanan->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header"><h2 class="modal-title fs-5" id="judulModalHapusPesanan{{ $itemPesanan->id }}">Hapus riwayat pesanan?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
                            <div class="modal-body">Riwayat <strong>{{ $itemPesanan->kode }}</strong> akan dihapus beserta detail dan berkas buktinya. Tindakan ini tidak dapat dibatalkan.</div>
                            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><form action="{{ route('pesanan.hapus', $itemPesanan->id) }}" method="POST">@csrf @method('DELETE')<button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Ya, hapus</button></form></div>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="card"><div class="card-body text-center py-5"><i class="bi bi-receipt display-4 text-primary"></i><h2 class="h5 mt-3">Belum ada pesanan</h2><p class="text-secondary">Pesanan Anda akan muncul di halaman ini.</p><a href="{{ route('produk') }}" class="btn btn-primary">Jelajahi Katalog</a></div></div>
        @endforelse
    </div>
    <div class="mt-4 d-flex flex-wrap justify-content-between align-items-center gap-2 text-secondary small"><span>Menampilkan {{ $pesanan->firstItem() ?? 0 }}–{{ $pesanan->lastItem() ?? 0 }} dari {{ $pesanan->total() }} pesanan</span>{{ $pesanan->links('pagination::bootstrap-5') }}</div>
@endsection
