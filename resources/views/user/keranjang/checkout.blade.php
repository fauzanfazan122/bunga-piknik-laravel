@extends('user.layouts.app')

@section('content')
    <nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb"><li class="breadcrumb-item"><a class="text-decoration-none text-body" href="{{ route('home') }}">Beranda</a></li><li class="breadcrumb-item"><a class="text-decoration-none text-body" href="{{ route('keranjang.index') }}">Keranjang Belanja</a></li><li class="breadcrumb-item active" aria-current="page">Checkout</li></ol></nav>
    <h1 class="h2 fw-bold mb-4">{{ $jenis === 'penyewaan' ? 'Konfirmasi Penyewaan' : 'Konfirmasi Pembelian' }}</h1>

    <form action="{{ route('pesanan.buat') }}" method="POST" enctype="multipart/form-data" id="formCheckout">
        @csrf
        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <section class="card shadow-sm">
                    <div class="card-body p-3 p-md-4">
                        <h2 class="h5 fw-semibold border-bottom pb-3 mb-4">Informasi Pengiriman</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama_penerima" class="form-label">Nama penerima <span class="text-danger">*</span></label>
                                <input type="text" id="nama_penerima" name="nama_penerima" value="{{ old('nama_penerima', $user->nama) }}" class="form-control @error('nama_penerima') is-invalid @enderror" maxlength="255" required>
                                @error('nama_penerima')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="no_hp" class="form-label">Nomor telepon <span class="text-danger">*</span></label>
                                <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="form-control @error('no_hp') is-invalid @enderror" maxlength="20" required>
                                @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="alamat" class="form-label">Alamat lengkap <span class="text-danger">*</span></label>
                                <textarea id="alamat" name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror" maxlength="2000" required>{{ old('alamat', $user->alamat) }}</textarea>
                                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="catatan" class="form-label">Catatan tambahan <span class="text-secondary">(opsional)</span></label>
                                <textarea id="catatan" name="catatan" rows="2" class="form-control @error('catatan') is-invalid @enderror" maxlength="1000">{{ old('catatan') }}</textarea>
                                @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            @if ($jenis === 'penyewaan')
                                <div class="col-md-6">
                                    <label for="tanggal_sewa" class="form-label">Tanggal mulai sewa <span class="text-danger">*</span></label>
                                    <input type="date" id="tanggal_sewa" name="tanggal_sewa" min="{{ now()->toDateString() }}" value="{{ old('tanggal_sewa') }}" class="form-control @error('tanggal_sewa') is-invalid @enderror" required>
                                    @error('tanggal_sewa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="lama_sewa" class="form-label">Lama sewa (hari) <span class="text-danger">*</span></label>
                                    <input type="number" id="lama_sewa" name="lama_sewa" min="1" max="30" value="{{ old('lama_sewa', 1) }}" class="form-control @error('lama_sewa') is-invalid @enderror" required>
                                    @error('lama_sewa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <div class="alert alert-warning mb-0">
                                        <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Ketentuan penyewaan</div>
                                        <div class="small">Pelanggan bertanggung jawab mengembalikan barang ke toko setelah masa sewa berakhir dengan cara yang dipilih sendiri. Keterlambatan dikenakan denda 110% dari tarif sewa per hari untuk setiap hari lewat batas pengembalian. Jika barang rusak atau hilang, pelanggan wajib mengganti 100% harga barang.</div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="ktp" class="form-label">Foto KTP <span class="text-danger">*</span></label>
                                    <input type="file" id="ktp" name="ktp" accept="image/jpeg,image/png" class="form-control @error('ktp') is-invalid @enderror" required>
                                    <div class="form-text">JPG atau PNG, maksimal 5 MB. File hanya dapat dilihat oleh admin.</div>
                                    @error('ktp')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                            @endif

                            <div class="col-12">
                                <span class="form-label d-block">Metode pengiriman <span class="text-danger">*</span></span>
                                <div class="d-flex flex-wrap gap-4">
                                    <div class="form-check"><input class="form-check-input" type="radio" name="metode_pengiriman" id="ambil_sendiri" value="ambil_sendiri" @checked(old('metode_pengiriman', 'ambil_sendiri') === 'ambil_sendiri') required><label class="form-check-label" for="ambil_sendiri">Ambil sendiri</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="metode_pengiriman" id="diantar" value="diantar" @checked(old('metode_pengiriman') === 'diantar')><label class="form-check-label" for="diantar">Diantar</label></div>
                                </div>
                                @error('metode_pengiriman')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                <div class="form-text mt-2">Untuk pengantaran, admin akan meminta penawaran dari pihak ketiga. Anda dapat menyetujui biayanya sebelum melakukan pembayaran.</div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="col-lg-4">
                <div class="card shadow-sm position-sticky cart-summary">
                    <div class="card-body p-3 p-md-4">
                        <h2 class="h5 fw-semibold border-bottom pb-3">Ringkasan Pesanan</h2>
                        <div class="checkout-items mb-3">
                            @foreach ($items as $item)
                                <div class="d-flex justify-content-between gap-3 py-2">
                                    <div><div class="fw-semibold">{{ $item['produk']->nama }}</div><div class="small text-secondary">{{ $item['jumlah'] }} × Rp {{ number_format($item['produk']->harga, 0, ',', '.') }}{{ $jenis === 'penyewaan' ? ' / hari' : '' }}</div></div>
                                    <span class="text-nowrap">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-between py-2"><span>{{ $jenis === 'penyewaan' ? 'Subtotal per hari' : 'Subtotal produk' }}</span><span>Rp <span id="subtotalText" data-subtotal="{{ $subtotal }}">{{ number_format($subtotal, 0, ',', '.') }}</span></span></div>
                        @if ($jenis === 'penyewaan')
                            <div class="d-flex justify-content-between py-2"><span>Durasi sewa</span><span><span id="durasiText">1</span> hari</span></div>
                        @endif
                        <div class="d-flex justify-content-between py-2"><span>Biaya pengiriman</span><span id="ongkirText" data-ongkir="{{ $biayaPengiriman }}">Rp 0</span></div>
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-1 gap-sm-3 border-top mt-2 pt-3"><strong>Total pembayaran</strong><strong class="checkout-total-value fs-5 text-primary text-sm-end" id="totalText">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                        <button type="submit" class="btn btn-primary w-100 mt-3">Buat Pesanan <i class="bi bi-check-circle ms-1"></i></button>
                        <p class="small text-secondary text-center mt-3 mb-0"><i class="bi bi-lock me-1"></i><span id="paymentHint">Transfer dan unggah bukti setelah pesanan dibuat.</span></p>
                    </div>
                </div>
            </aside>
        </div>
    </form>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const subtotal = Number(document.getElementById('subtotalText').dataset.subtotal);
            const radiosPengiriman = document.querySelectorAll('[name="metode_pengiriman"]');
            const inputDurasi = document.getElementById('lama_sewa');

            function hitungTotal() {
                const metode = document.querySelector('[name="metode_pengiriman"]:checked')?.value;
                const durasi = inputDurasi ? Math.max(1, Number(inputDurasi.value || 1)) : 1;
                const subtotalHitung = subtotal * durasi;

                document.getElementById('subtotalText').textContent = subtotalHitung.toLocaleString('id-ID');
                document.getElementById('ongkirText').textContent = metode === 'diantar' ? 'Menunggu admin' : 'Rp 0';
                document.getElementById('totalText').textContent = metode === 'diantar'
                    ? 'Menunggu konfirmasi'
                    : 'Rp ' + subtotalHitung.toLocaleString('id-ID');
                document.getElementById('paymentHint').textContent = metode === 'diantar'
                    ? 'Pembayaran dilakukan setelah Anda menyetujui penawaran biaya antar.'
                    : 'Transfer dan unggah bukti setelah pesanan dibuat.';

                const durasiText = document.getElementById('durasiText');
                if (durasiText) durasiText.textContent = durasi;
            }

            radiosPengiriman.forEach((radio) => radio.addEventListener('change', hitungTotal));
            if (inputDurasi) inputDurasi.addEventListener('input', hitungTotal);
            hitungTotal();
        });
    </script>
@endsection
