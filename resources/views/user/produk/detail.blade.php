@extends('user.layouts.app')

@section('content')
    @php($jenisProduk = mb_strtolower($produk->jenis))
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-decoration-none text-body" href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a class="text-decoration-none text-body" href="{{ route('produk') }}">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $produk->nama }}</li>
        </ol>
    </nav>

    <div class="row g-4 align-items-start">
        <div class="col-lg-6">
            <div class="card shadow-sm overflow-hidden">
                @if ($produk->gambar)
                    <div class="product-detail-image-wrap d-flex align-items-center justify-content-center"><img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="product-detail-image "></div>
                @else
                    <div class="product-detail-image-wrap d-flex align-items-center justify-content-center bg-primary-subtle text-primary"><i class="bi bi-flower1 display-1" aria-hidden="true"></i></div>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <span class="badge bg-primary-subtle text-primary mb-2">{{ ucwords($produk->kategori) }}</span>
            <h1 class="display-6 fw-bold">{{ $produk->nama }}</h1>
            @if ($produk->stock > 0)
                <span class="badge text-bg-success">Tersedia · {{ $produk->stock }} unit</span>
            @else
                <span class="badge text-bg-danger">Stok habis</span>
            @endif
            <p class="fs-3 fw-semibold text-primary mt-3 mb-2">
                Rp {{ number_format($produk->harga, 0, ',', '.') }}{{ $jenisProduk === 'penyewaan' ? ' / hari' : '' }}
            </p>
            <p class="text-secondary">{{ $produk->deskripsi }}</p>

            @if (Auth::check() && Auth::user()->role === 'pelanggan')
                <form action="{{ route('keranjang.tambah', $produk->id) }}" method="POST" class="row g-2 align-items-end mt-4">
                    @csrf
                    <div class="col-4 col-sm-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" id="jumlah" class="form-control" value="1" min="1" max="{{ $produk->stock }}" required>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary btn-lg" @disabled($produk->stock < 1)>
                            <i class="bi bi-cart-plus me-2"></i>{{ $jenisProduk === 'penyewaan' ? 'Tambah untuk disewa' : 'Tambah ke keranjang' }}
                        </button>
                    </div>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg mt-4">Masuk untuk memesan</a>
            @endif

            @if ($jenisProduk === 'penyewaan')
                <div class="alert alert-info mt-4 mb-0"><i class="bi bi-info-circle me-2"></i>Tanggal dan lama sewa diatur saat checkout. KTP diperlukan untuk pesanan sewa.</div>
            @endif
        </div>
    </div>
@endsection
