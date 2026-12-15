@extends('user.layouts.app')
@section('content')
    @php($menungguOngkir = $pesanan->status === 'menunggu_pembayaran' && $pesanan->metode_pengiriman === 'diantar' && in_array($pesanan->status_pengantaran, ['menunggu_konfirmasi', 'ditawarkan'], true))
    @php($labelStatus = ['menunggu_pembayaran' => 'Menunggu Pembayaran', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'belum_dimulai' => 'Belum dimulai', 'sedang_disewa' => 'Sedang disewa', 'belum_dikembalikan' => 'Belum dikembalikan', 'sudah_dikembalikan' => 'Sudah dikembalikan', 'dibatalkan' => 'Dibatalkan'])
    @php($kelasStatus = ['menunggu_pembayaran' => 'text-bg-warning', 'diproses' => 'text-bg-info', 'dikirim' => 'text-bg-primary', 'selesai' => 'text-bg-success', 'dibatalkan' => 'text-bg-danger'])
    @php($kelasStatusSewa = ['menunggu_pembayaran' => 'text-bg-warning', 'belum_dimulai' => 'text-bg-secondary', 'sedang_disewa' => 'text-bg-primary', 'belum_dikembalikan' => 'text-bg-danger', 'sudah_dikembalikan' => 'text-bg-success', 'dibatalkan' => 'text-bg-danger'])
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-decoration-none text-body" href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a class="text-decoration-none text-body" href="{{ route('riwayat') }}">Riwayat
                    Pesanan</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $pesanan->kode }}</li>
        </ol>
    </nav>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">Detail Pesanan {{ $pesanan->kode }}</h1>
            <div class="text-secondary">{{ $pesanan->created_at->format('d M Y, H:i') }}</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if ($pesanan->jenis === 'penyewaan')
                <span class="badge {{ $kelasStatusSewa[$pesanan->status] ?? 'text-bg-secondary' }} fs-6">{{ $pesanan->status_penyewaan_label }}</span>
            @else
                <span class="badge {{ $kelasStatus[$pesanan->status] ?? 'text-bg-secondary' }} fs-6">{{ $labelStatus[$pesanan->status] ?? $pesanan->status }}</span>
            @endif
            @if ($menungguOngkir)
                <span
                    class="badge text-bg-warning fs-6">{{ $pesanan->status_pengantaran === 'ditawarkan' ? 'Menunggu persetujuan ongkir' : 'Menunggu ongkir' }}</span>
            @endif
        </div>
    </div>
    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <section class="card shadow-sm mb-4">
                <div class="card-header bg-primary-subtle fw-semibold py-3"><i class="bi bi-bag me-2"></i>Daftar Produk
                </div>
                <div class="card-body p-3 p-md-4">
                    @foreach ($pesanan->detail as $item)
                        <div class="d-flex align-items-center gap-3 {{ !$loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                            @if ($item->produk?->gambar)
                                <img src="{{ asset('storage/' . $item->produk->gambar) }}" alt="{{ $item->nama_produk }}"
                                class="order-product-image rounded-3">@else<div
                                    class="order-product-image rounded-3 bg-primary-subtle text-primary d-grid place-items-center">
                                    <i class="bi bi-flower1 fs-1"></i>
                                </div>
                            @endif
                            <div class="flex-grow-1">
                                <h2 class="h6 fw-semibold mb-1">{{ $item->nama_produk }}</h2>
                                <div class="small text-secondary">{{ $item->jumlah }} × Rp
                                    {{ number_format($item->harga, 0, ',', '.') }}{{ $pesanan->jenis === 'penyewaan' ? ' / hari' : '' }}
                                </div>
                            </div><strong class="text-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                </div>
                <div class="card-footer bg-primary-subtle p-3 p-md-4">
                    @if ($pesanan->jenis === 'penyewaan')
                        <div class="d-flex justify-content-between mb-2"><span>Durasi
                                sewa</span><span>{{ $pesanan->lama_sewa }} hari
                                ({{ $pesanan->tanggal_sewa?->format('d M Y') }} –
                                {{ $pesanan->tanggal_pengembalian?->format('d M Y') }})</span></div>
                    @endif
                    <div class="d-flex justify-content-between mb-2"><span>Subtotal produk</span><span>Rp
                            {{ number_format($pesanan->subtotal, 0, ',', '.') }}</span></div>
                    <div class="d-flex justify-content-between mb-2"><span>Biaya antar</span><span>
                            @if ($menungguOngkir)
                                Menunggu konfirmasi admin
                            @else
                                Rp {{ number_format($pesanan->biaya_pengiriman, 0, ',', '.') }}
                            @endif
                        </span></div>
                    <div class="d-flex justify-content-between border-top pt-3">
                        <strong>{{ $menungguOngkir ? 'Total sementara' : 'Total pembayaran' }}</strong><strong
                            class="fs-4 text-primary">
                            @if ($menungguOngkir)
                                Menunggu konfirmasi
                            @else
                                Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                            @endif
                        </strong>
                    </div>
                </div>
            </section>
            @if ($pesanan->jenis === 'penyewaan')
                <section class="card shadow-sm mb-4">
                    <div class="card-header bg-primary-subtle fw-semibold py-3"><i class="bi bi-calendar-check me-2"></i>Pemantauan Penyewaan</div>
                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6"><div class="small text-secondary">Mulai sewa</div><div>{{ $pesanan->tanggal_sewa?->format('d M Y') ?? '-' }}</div></div>
                            <div class="col-sm-6"><div class="small text-secondary">Batas pengembalian</div><div>{{ $pesanan->tanggal_pengembalian?->format('d M Y') ?? '-' }}</div></div>
                            <div class="col-sm-6"><div class="small text-secondary">Hari keterlambatan</div><div>{{ $pesanan->jumlah_hari_terlambat }} hari</div></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3">
                            <span>{{ $pesanan->status === 'sudah_dikembalikan' ? 'Denda keterlambatan tercatat' : 'Estimasi denda keterlambatan' }}</span>
                            <strong class="{{ $pesanan->denda_keterlambatan > 0 ? 'text-danger' : '' }}">Rp {{ number_format($pesanan->denda_keterlambatan, 0, ',', '.') }}</strong>
                        </div>
                        <p class="small text-secondary mb-0">Pelanggan bertanggung jawab mengembalikan barang ke toko setelah masa sewa berakhir dengan cara yang dipilih sendiri. Status pengembalian akan diperbarui oleh admin. Denda keterlambatan sebesar 110% tarif sewa per hari mulai dihitung setelah batas pengembalian. Barang rusak atau hilang wajib diganti sebesar 100% harga barang.</p>
                        @if ($pesanan->ktp_path)
                            <div class="mt-4">
                                <div class="small text-secondary mb-2">Foto KTP yang diunggah</div>
                                <div class="pesanan-bukti-preview">
                                    <img src="{{ route('pesanan.ktp', $pesanan->id, false) }}" alt="Foto KTP pesanan {{ $pesanan->kode }}" class="pesanan-bukti-gambar">
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
            @endif
            <section class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-semibold mb-3">Informasi Pesanan</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="small text-secondary">Nama penerima</div>
                            <div>{{ $pesanan->nama_penerima }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-secondary">Nomor telepon</div>
                            <div>{{ $pesanan->no_hp }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-secondary">Metode pengiriman</div>
                            <div>{{ $pesanan->metode_pengiriman === 'ambil_sendiri' ? 'Ambil sendiri' : 'Diantar' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-secondary">Status pembayaran</div>
                            <div>{{ ucwords(str_replace('_', ' ', $pesanan->status_pembayaran)) }}</div>
                        </div>
                        <div class="col-12">
                            <div class="small text-secondary">Alamat</div>
                            <div>{{ $pesanan->alamat }}</div>
                        </div>
                        @if ($pesanan->catatan)
                            <div class="col-12">
                                <div class="small text-secondary">Catatan</div>
                                <div>{{ $pesanan->catatan }}</div>
                            </div>
                        @endif
                    </div>
                    @if ($pesanan->status === 'menunggu_pembayaran' && $pesanan->status_pembayaran !== 'terverifikasi')
                        <form action="{{ route('pesanan.batal', $pesanan->id) }}" method="POST" class="mt-4"
                            onsubmit="return confirm('Batalkan pesanan ini?')">@csrf<button
                                class="btn btn-outline-danger">Batalkan Pesanan</button></form>
                    @endif
                </div>
            </section>
        </div>
        <aside class="col-lg-4">
            <section class="card shadow-sm mb-4">
                <div class="card-header bg-primary-subtle fw-semibold py-3"><i class="bi bi-credit-card me-2"></i>Pembayaran
                </div>
                <div class="card-body p-3 p-md-4">
                    @if ($pesanan->status_pembayaran === 'terverifikasi')
                        <div class="alert alert-success mb-0">Pembayaran sudah diverifikasi.</div>
                    @elseif ($pesanan->status === 'dibatalkan')
                        <div class="alert alert-danger mb-0">Pesanan ini telah dibatalkan.</div>
                    @elseif ($pesanan->metode_pengiriman === 'diantar' && $pesanan->status_pengantaran === 'menunggu_konfirmasi')
                        <div class="alert alert-info mb-0"><i class="bi bi-truck me-2"></i>Admin sedang meminta harga kepada
                            pihak pengantaran. Anda dapat membayar setelah biaya antar dikonfirmasi.</div>
                    @elseif ($pesanan->metode_pengiriman === 'diantar' && $pesanan->status_pengantaran === 'ditawarkan')
                        <div class="alert alert-warning">
                            <div class="fw-semibold">Penawaran biaya antar</div>
                            <div class="fs-4">Rp {{ number_format($pesanan->biaya_pengiriman, 0, ',', '.') }}</div>
                            <div class="small">Total pesanan setelah ongkir: Rp
                                {{ number_format($pesanan->total, 0, ',', '.') }}</div>
                        </div>
                        <p class="small text-secondary">Setujui penawaran ini untuk melanjutkan pembayaran. Jika tidak
                            sesuai, Anda dapat membatalkan pesanan.</p>
                        <form method="POST" action="{{ route('pesanan.setujui-ongkir', $pesanan->id) }}">@csrf<button
                                class="btn btn-primary w-100"><i class="bi bi-check-circle me-2"></i>Saya setuju dan lanjut
                                bayar</button></form>
                    @else
                        <p class="text-secondary small">Transfer sesuai total pesanan ke rekening berikut:</p>
                        @if ($pengaturan?->nama_bank && $pengaturan?->nomor_rekening)
                            <div class="border rounded-3 p-3 mb-3">
                                <div class="fw-semibold">{{ $pengaturan->nama_bank }}</div>
                                <div class="fs-5">{{ $pengaturan->nomor_rekening }}</div>
                                <div class="small text-secondary">a.n.
                                    {{ $pengaturan->atas_nama_rekening ?: $pengaturan->nama_toko }}</div>
                        </div>@else<div class="alert alert-warning">Informasi rekening belum tersedia. Hubungi admin
                                sebelum transfer.</div>
                        @endif
                        @if ($pesanan->bukti_pembayaran_path)
                            <div class="alert alert-info small">Bukti transfer sudah dikirim dan sedang menunggu verifikasi.
                            </div>
                            @php($ekstensiBukti = strtolower(pathinfo($pesanan->bukti_pembayaran_path, PATHINFO_EXTENSION)))
                            @if (in_array($ekstensiBukti, ['jpg', 'jpeg', 'png'], true))
                                <div class="pesanan-bukti-preview mb-3">
                                    <img src="{{ route('pesanan.unduh-bukti', $pesanan->id, false) }}" alt="Bukti transfer pesanan {{ $pesanan->kode }}" class="pesanan-bukti-gambar">
                                </div>
                            @else
                                <a href="{{ route('pesanan.unduh-bukti', $pesanan->id, false) }}" target="_blank" rel="noopener" class="btn btn-outline-primary w-100 mb-3"><i class="bi bi-file-earmark-pdf me-2"></i>Lihat bukti transfer</a>
                            @endif
                        @endif
                        <form action="{{ route('pesanan.kirim-bukti', $pesanan->id) }}" method="POST"
                            enctype="multipart/form-data">@csrf<label for="bukti_pembayaran"
                                class="form-label fw-semibold">{{ $pesanan->status_pembayaran === 'ditolak' ? 'Unggah ulang bukti pembayaran' : 'Unggah bukti transfer' }}</label><input
                                type="file" id="bukti_pembayaran" name="bukti_pembayaran"
                                accept="image/jpeg,image/png,application/pdf"
                                class="form-control @error('bukti_pembayaran') is-invalid @enderror" required>
                            <div class="form-text">JPG, PNG, atau PDF. Maksimal 2 MB.</div>
                            @error('bukti_pembayaran')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <button class="btn btn-primary w-100 mt-3"><i class="bi bi-cloud-arrow-up me-2"></i>Kirim
                                Bukti Pembayaran</button>
                        </form>
                    @endif
                </div>
            </section>
            <div class="card bg-primary-subtle border-0">
                <div class="card-body text-center">
                    <div class="text-secondary">Butuh bantuan dengan pesanan Anda?</div><a href="{{ route('kontak') }}"
                        class="fw-semibold text-primary text-decoration-none"><i class="bi bi-headset me-1"></i>Hubungi
                        Customer Service</a>
                </div>
            </div>
            @if ($pesanan->bisa_diulas)
                <section class="card shadow-sm mt-4">
                    <div class="card-header bg-primary-subtle fw-semibold py-3"><i class="bi bi-star me-2"></i>Ulasan Pesanan</div>
                    <div class="card-body p-3 p-md-4">
                        @if ($pesanan->ulasan)
                            <p class="small text-secondary">Anda sudah memberikan ulasan. Anda dapat memperbaruinya di bawah.</p>
                        @endif
                        <form method="POST" action="{{ route('pesanan.ulasan', $pesanan->id) }}">
                            @csrf
                            <fieldset class="mb-3">
                                <legend class="form-label fw-semibold">Penilaian bintang</legend>
                                <div class="d-flex flex-wrap gap-2">
                                    @for ($bintang = 1; $bintang <= 5; $bintang++)
                                        <input class="btn-check" type="radio" name="bintang" id="bintang{{ $bintang }}" value="{{ $bintang }}" @checked((string) old('bintang', $pesanan->ulasan?->bintang) === (string) $bintang) required>
                                        <label class="btn btn-outline-warning review-star-choice" for="bintang{{ $bintang }}" aria-label="{{ $bintang }} bintang">
                                            @for ($ikon = 1; $ikon <= $bintang; $ikon++)<i class="bi bi-star-fill"></i>@endfor
                                        </label>
                                    @endfor
                                </div>
                                @error('bintang')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                            </fieldset>
                            <label for="pesanUlasan" class="form-label fw-semibold">Pesan</label>
                            <textarea id="pesanUlasan" name="pesan" rows="4" maxlength="1000" class="form-control @error('pesan') is-invalid @enderror" required>{{ old('pesan', $pesanan->ulasan?->pesan) }}</textarea>
                            @error('pesan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <button type="submit" class="btn btn-primary w-100 mt-3"><i class="bi bi-send me-2"></i>{{ $pesanan->ulasan ? 'Perbarui ulasan' : 'Kirim ulasan' }}</button>
                        </form>
                    </div>
                </section>
            @endif
        </aside>
    </div>
@endsection
