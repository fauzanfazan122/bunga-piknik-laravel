@extends('admin.layouts.app')
@section('page_title', 'Detail Transaksi')
@section('content')
    <div class="mb-4">
        <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a class="text-decoration-none text-body" href="{{ route('admin.transaksi.index') }}">Transaksi</a></li><li class="breadcrumb-item active" aria-current="page">Detail Transaksi</li></ol></nav>
        <h2 class="h4 fw-semibold mb-1">Pesanan {{ $pesanan->kode }}</h2><p class="text-secondary mb-0">Dibuat {{ $pesanan->created_at->format('d M Y, H:i') }}</p>
    </div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    <div class="row g-3"><div class="col-xl-8">
        <section class="card admin-card mb-3"><div class="card-header fw-semibold py-3">Produk {{ $pesanan->jenis === 'penyewaan' ? 'yang Disewa' : 'yang Dipesan' }}</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th class="ps-3">Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead><tbody>@foreach ($pesanan->detail as $item)<tr><td class="ps-3">{{ $item->nama_produk }}</td><td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td><td>{{ $item->jumlah }}</td><td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td></tr>@endforeach</tbody></table></div>
            <div class="p-3 ms-auto" style="max-width:360px"><div class="d-flex justify-content-between"><span>Subtotal</span><span>Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</span></div><div class="d-flex justify-content-between"><span>Biaya antar</span><span>{{ $pesanan->metode_pengiriman === 'diantar' && $pesanan->status_pengantaran === 'menunggu_konfirmasi' ? 'Menunggu konfirmasi' : 'Rp ' . number_format($pesanan->biaya_pengiriman, 0, ',', '.') }}</span></div><div class="d-flex justify-content-between border-top mt-2 pt-2 fw-semibold"><span>Total</span><span>{{ $pesanan->metode_pengiriman === 'diantar' && $pesanan->status_pengantaran === 'menunggu_konfirmasi' ? 'Menunggu konfirmasi' : 'Rp ' . number_format($pesanan->total, 0, ',', '.') }}</span></div></div>
        </section>
        @if ($pesanan->ulasan)
            <section class="card admin-card mb-3">
                <div class="card-header fw-semibold py-3">Ulasan Pelanggan</div>
                <div class="card-body">
                    <div class="text-warning mb-2" aria-label="{{ $pesanan->ulasan->bintang }} dari 5 bintang">
                        @for ($bintang = 1; $bintang <= 5; $bintang++)<i class="bi {{ $bintang <= $pesanan->ulasan->bintang ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
                        <span class="text-body ms-2">{{ $pesanan->ulasan->bintang }}/5</span>
                    </div>
                    <p class="mb-1">{{ $pesanan->ulasan->pesan }}</p>
                    <small class="text-secondary">{{ $pesanan->ulasan->created_at->format('d M Y, H:i') }}</small>
                </div>
            </section>
        @endif
        @if ($pesanan->metode_pengiriman === 'diantar')
            <section class="card admin-card mb-3"><div class="card-header fw-semibold py-3">Konfirmasi biaya antar</div><div class="card-body">
                @if ($pesanan->status_pengantaran === 'menunggu_konfirmasi' && $pesanan->status !== 'dibatalkan')
                    <p class="text-secondary">Tentukan biaya dari pihak pengantaran. Pelanggan akan menyetujui penawaran sebelum melakukan pembayaran.</p>
                    <form method="POST" action="{{ route('admin.transaksi.ongkir', $pesanan->id) }}" class="row g-2 align-items-end">@csrf @method('PATCH')<div class="col-md-8"><label class="form-label" for="biaya_pengiriman">Biaya antar (Rp)</label><input id="biaya_pengiriman" name="biaya_pengiriman" type="number" min="0" step="1" max="99999999" value="{{ old('biaya_pengiriman') }}" class="form-control @error('biaya_pengiriman') is-invalid @enderror" required>@error('biaya_pengiriman')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><div class="col-md-4 d-grid"><button class="btn btn-primary">Kirim penawaran</button></div></form>
                @elseif ($pesanan->status_pengantaran === 'ditawarkan')<div class="alert alert-warning mb-0">Penawaran Rp {{ number_format($pesanan->biaya_pengiriman,0,',','.') }} sudah dikirim. Menunggu persetujuan pelanggan.</div>
                @elseif ($pesanan->status_pengantaran === 'disetujui')<div class="alert alert-success mb-0">Pelanggan menyetujui biaya antar Rp {{ number_format($pesanan->biaya_pengiriman,0,',','.') }}.</div>
                @else<div class="text-secondary">Pesanan ini tidak memerlukan pengantaran.</div>@endif
            </div></section>
        @endif
        <section class="card admin-card">
            <div class="card-header fw-semibold py-3">Bukti dan dokumen</div>
            <div class="card-body d-flex flex-wrap gap-3">
                @if ($pesanan->bukti_pembayaran_path)
                    @php($ekstensiBukti = strtolower(pathinfo($pesanan->bukti_pembayaran_path, PATHINFO_EXTENSION)))
                    @if (in_array($ekstensiBukti, ['jpg', 'jpeg', 'png'], true))
                        <div class="transaksi-dokumen-preview">
                            <div class="small text-secondary mb-2">Bukti pembayaran</div>
                            <a href="{{ route('admin.transaksi.bukti', $pesanan->id, false) }}" target="_blank" rel="noopener">
                                <img src="{{ route('admin.transaksi.bukti', $pesanan->id, false) }}" alt="Bukti pembayaran {{ $pesanan->kode }}" class="transaksi-dokumen-gambar">
                            </a>
                        </div>
                    @else
                        <a class="btn btn-outline-primary align-self-start" href="{{ route('admin.transaksi.bukti', $pesanan->id, false) }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark-pdf me-2"></i>Lihat bukti pembayaran</a>
                    @endif
                @else
                    <span class="text-secondary">Belum ada bukti pembayaran.</span>
                @endif
                @if ($pesanan->ktp_path)
                    <div class="transaksi-dokumen-preview">
                        <div class="small text-secondary mb-2">KTP pelanggan</div>
                        <a href="{{ route('admin.transaksi.ktp', $pesanan->id, false) }}" target="_blank" rel="noopener">
                            <img src="{{ route('admin.transaksi.ktp', $pesanan->id, false) }}" alt="KTP pelanggan {{ $pesanan->pelanggan?->nama ?? '' }}" class="transaksi-dokumen-gambar">
                        </a>
                    </div>
                @endif
            </div>
        </section>
    </div><aside class="col-xl-4">
        <section class="card admin-card mb-3"><div class="card-header fw-semibold py-3">Pelanggan dan pengiriman</div><div class="card-body"><div class="fw-semibold">{{ $pesanan->pelanggan?->nama ?? '-' }}</div><div class="text-secondary">{{ $pesanan->pelanggan?->email ?? '-' }}</div><hr><div class="small text-secondary">Penerima</div><div>{{ $pesanan->nama_penerima }} · {{ $pesanan->no_hp }}</div><div class="small text-secondary mt-2">Alamat</div><div>{{ $pesanan->alamat }}</div><div class="small text-secondary mt-2">Metode</div><div>{{ $pesanan->metode_pengiriman === 'diantar' ? 'Diantar' : 'Ambil sendiri' }}</div>@if ($pesanan->jenis === 'penyewaan')<div class="small text-secondary mt-2">Masa sewa</div><div>{{ $pesanan->tanggal_sewa?->format('d M Y') }} – {{ $pesanan->tanggal_pengembalian?->format('d M Y') }} ({{ $pesanan->lama_sewa }} hari)</div><div class="small text-secondary mt-2">Status pesanan</div><div class="fw-semibold">{{ $pesanan->status_penyewaan_label }}</div><div class="small text-secondary mt-2">Hari terlambat / denda</div><div>{{ $pesanan->jumlah_hari_terlambat }} hari · Rp {{ number_format($pesanan->denda_keterlambatan, 0, ',', '.') }}</div>@endif @if ($pesanan->catatan)<div class="small text-secondary mt-2">Catatan</div><div>{{ $pesanan->catatan }}</div>@endif</div></section>
        @php($opsiStatus = $pesanan->jenis === 'penyewaan' ? ['menunggu_pembayaran' => 'Menunggu pembayaran', 'belum_dimulai' => 'Belum dimulai', 'sedang_disewa' => 'Sedang disewa', 'belum_dikembalikan' => 'Belum dikembalikan', 'sudah_dikembalikan' => 'Sudah dikembalikan', 'dibatalkan' => 'Dibatalkan'] : ['menunggu_pembayaran' => 'Menunggu pembayaran', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'])
        <form method="POST" action="{{ route('admin.transaksi.update', $pesanan->id) }}" class="card admin-card"><div class="card-header fw-semibold py-3">Perbarui status</div><div class="card-body">@csrf @method('PATCH')<label class="form-label" for="status_pembayaran">Pembayaran</label><select id="status_pembayaran" name="status_pembayaran" class="form-select mb-3" required>@foreach (['belum_dibayar'=>'Belum dibayar','menunggu_verifikasi'=>'Menunggu verifikasi','terverifikasi'=>'Terverifikasi','ditolak'=>'Ditolak'] as $value=>$label)<option value="{{ $value }}" @selected($pesanan->status_pembayaran === $value)>{{ $label }}</option>@endforeach</select><label class="form-label" for="status">Status pesanan</label><select id="status" name="status" class="form-select mb-2" required>@foreach ($opsiStatus as $value=>$label)<option value="{{ $value }}" @selected($pesanan->status === $value)>{{ $label }}</option>@endforeach</select>@if($pesanan->jenis === 'penyewaan')<div class="form-text mb-3">Pelanggan bertanggung jawab mengembalikan barang ke toko. Admin memperbarui status saat barang sudah diterima.</div>@else<div class="mb-3"></div>@endif<button class="btn btn-primary w-100">Simpan status</button></div></form>
    </aside></div>
@endsection
