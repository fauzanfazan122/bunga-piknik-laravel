@extends('admin.layouts.app')
@section('page_title', 'Detail Produk')
@section('content')
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item "><a class="text-decoration-none text-body"
                        href="{{ route('admin.produk.index') }}">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Produk</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h4 fw-semibold mb-1">Detail Produk</h2>
                <p class="text-secondary mb-0">Informasi lengkap produk.</p>
            </div>


            <div class="d-md-flex d-none gap-2">
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapusProduk">
                    <i class="bi bi-trash me-2"></i>Hapus
                </button>

                <a href="{{ route('admin.produk.edit', $produk->id) }}" class="btn btn-primary"><i
                        class="bi bi-pencil me-2"></i>Edit
                    Produk
                </a>
            </div>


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

    <div class="mt-3 d-md-none d-block gap-2">

        <a href="{{ route('admin.produk.edit', $produk->id) }}" class="mb-2 btn btn-primary d-block"><i
                class="bi bi-pencil me-2"></i>Edit
            Produk
        </a>

        <button type="button" class="btn btn-danger d-block w-100" data-bs-toggle="modal" data-bs-target="#modalHapusProduk">
            <i class="bi bi-trash me-2"></i>Hapus
        </button>
    </div>

    <div class="modal fade" id="modalHapusProduk" tabindex="-1" aria-labelledby="judulModalHapusProduk" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('admin.produk.destroy', $produk->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="judulModalHapusProduk">Konfirmasi Hapus Produk</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus produk <strong>{{ $produk->nama }}</strong>? Tindakan ini tidak dapat dibatalkan.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i>Ya, hapus produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
