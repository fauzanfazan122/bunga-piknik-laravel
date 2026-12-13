@extends('user.layouts.app')

@section('content')
    <nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb"><li class="breadcrumb-item"><a class="text-decoration-none text-body" href="{{ route('home') }}">Beranda</a></li><li class="breadcrumb-item active" aria-current="page">Keranjang Belanja</li></ol></nav>
    <h1 class="h2 fw-bold mb-4">Keranjang Belanja</h1>

    @if ($items->isEmpty())
        <div class="card shadow-sm"><div class="card-body text-center py-5">
            <i class="bi bi-cart3 display-4 text-primary"></i>
            <h2 class="h4 mt-3">Keranjang Anda masih kosong</h2>
            <p class="text-secondary">Pilih bunga atau produk sewa yang Anda butuhkan.</p>
            <a href="{{ route('produk') }}" class="btn btn-primary">Jelajahi Katalog</a>
        </div></div>
    @else
        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    @foreach ($items as $item)
                        <div class="cart-line-item p-3 p-md-4 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="row align-items-center g-3">
                                <div class="col-4 col-md-2">
                                    @if ($item['produk']->gambar)
                                        <img src="{{ asset('storage/' . $item['produk']->gambar) }}" alt="{{ $item['produk']->nama }}" class="cart-product-image rounded-3">
                                    @else
                                        <div class="cart-product-image rounded-3 d-grid place-items-center bg-primary-subtle text-primary"><i class="bi bi-flower1 fs-2"></i></div>
                                    @endif
                                </div>
                                <div class="col-8 col-md-10">
                                    <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                                        <div>
                                            <span class="badge bg-primary-subtle text-primary mb-1">{{ ucwords($item['produk']->kategori) }}</span>
                                            <h2 class="h5 fw-semibold mb-1">{{ $item['produk']->nama }}</h2>
                                            <div class="text-primary fw-semibold">Rp {{ number_format($item['produk']->harga, 0, ',', '.') }}{{ $jenis === 'penyewaan' ? ' / hari' : '' }}</div>
                                            <form action="{{ route('keranjang.update', $item['produk']->id) }}" method="POST" class="d-flex align-items-center gap-2 mt-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="jumlah_{{ $item['produk']->id }}" class="small text-secondary">Jumlah</label>
                                                <input type="number" id="jumlah_{{ $item['produk']->id }}" name="jumlah" value="{{ $item['jumlah'] }}" min="1" max="{{ $item['produk']->stock }}" class="form-control form-control-sm quantity-input" required>
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Perbarui</button>
                                            </form>
                                        </div>
                                        <div class="text-md-end">
                                            <div class="text-secondary small">Subtotal</div>
                                            <strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                                            <form action="{{ route('keranjang.hapus', $item['produk']->id) }}" method="POST" class="mt-2">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <form action="{{ route('keranjang.kosongkan') }}" method="POST" class="text-end mt-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-link text-danger">Kosongkan keranjang</button>
                </form>
            </div>

            <aside class="col-lg-4">
                <div class="card shadow-sm position-sticky cart-summary">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-semibold border-bottom pb-3">Ringkasan Pesanan</h2>
                        <div class="d-flex justify-content-between mb-3"><span class="text-secondary">Subtotal</span><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                        @if ($jenis === 'penyewaan')
                            <p class="small text-secondary">Biaya sewa dihitung per hari. Pilih tanggal dan durasi saat checkout.</p>
                        @else
                            <p class="small text-secondary">Jika memilih pengantaran, admin akan mengonfirmasi biaya dari pihak ketiga sebelum Anda membayar.</p>
                        @endif
                        <div class="d-flex justify-content-between border-top pt-3 mb-3"><span class="fw-semibold">Total sementara</span><strong class="fs-5 text-primary">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                        <a href="{{ route('keranjang.checkout') }}" class="btn btn-primary w-100">Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i></a>
                        <div class="small text-secondary text-center mt-3"><i class="bi bi-lock me-1"></i>Pesanan aman dan hanya terlihat oleh akun Anda.</div>
                    </div>
                </div>
            </aside>
        </div>
    @endif
@endsection
