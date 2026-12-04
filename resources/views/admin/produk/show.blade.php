@extends('admin.layouts.app')
@section('page_title', 'Detail Produk')
@section('content')
    <div class="mb-4">
        <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);"
            aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item "><a class="text-decoration-none text-black"
                        href="{{ route('admin.produk.index') }}">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Produk</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h4 fw-semibold mb-1">Detail Produk</h2>
                <p class="text-secondary mb-0">Informasi lengkap produk.</p>
            </div>


            <a href="{{ route('admin.produk.edit', $produk->id) }}" class="btn btn-primary"><i
                    class="bi bi-pencil me-2"></i>Edit
                Produk
            </a>
        </div>
    </div>
    <div class="card admin-card">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="rounded-3 bg-danger-subtle d-grid place-items-center text-danger" style="height: 260px">
                        <img class="img-fluid h-100 object-fit-cover" src="{{ asset('storage/' . $produk->gambar) }}"
                            alt="{{ $produk->nama }}">
                    </div>
                </div>
                <div class="col-md-8">
                    @if ($produk->stock > 0)
                        <span class="badge text-bg-success mb-2">Tersedia</span>
                    @else
                        <span class="badge text-bg-danger mb-2">Habis</span>
                    @endif

                    <h3 class="h4 fw-semibold">{{ $produk->nama }}</h3>
                    <p class="text-secondary">{{ $produk->deskripsi }}</p>
                    <div class="row g-3 mt-3">
                        <div class="col-sm-6">
                            <div class="text-secondary small">Kategori</div>
                            <div class="fw-semibold">{{ $produk->kategori }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-secondary small">Harga</div>
                            <div class="fw-semibold">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-secondary small">Stok tersedia</div>
                            <div class="fw-semibold">{{ $produk->stock }} unit</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-secondary small">Jenis</div>
                            <div class="fw-semibold">{{ $produk->jenis }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
