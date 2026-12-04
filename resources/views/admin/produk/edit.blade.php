@extends('admin.layouts.app')
@section('page_title', 'Edit Produk')
@section('content')
    <div class="mb-4">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item "><a class="text-decoration-none text-body"
                        href="{{ route('admin.produk.index') }}">Produk</a></li>
                <li class="breadcrumb-item "><a class="text-decoration-none text-body"
                        href="{{ route('admin.produk.show', $produk->id) }}">Detail Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Produk</li>
            </ol>
        </nav>

        <h2 class="h4 fw-semibold mb-1">Edit Produk</h2>
        <p class="text-secondary mb-0">Perbarui informasi produk.</p>
    </div>


    {{-- alert --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card admin-card">

        <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label">Nama Produk</label><input name="nama"
                            class="form-control" value="{{ $produk->nama }}">
                        @error('nama')
                            <p class="mt-2 text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-md-4"><label for="kategori" class="form-label">Kategori</label>

                        <select id="kategori" name="kategori" class="form-select" required>
                            @foreach ($kategori as $itemKategori)
                                <option value="{{ $itemKategori->nama }}"
                                    @selected(old('kategori', $produk->kategori) == $itemKategori->nama)>
                                    {{ ucwords($itemKategori->nama) }}
                                </option>
                            @endforeach
                            @if (!$kategori->contains('nama', $produk->kategori))
                                <option value="{{ $produk->kategori }}" selected>{{ ucwords($produk->kategori) }}</option>
                            @endif
                            <option value="__tambah_kategori__">+ Tambah kategori baru</option>
                        </select>
                        @error('kategori')
                            <p class="mt-2 text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-md-4"><label class="form-label">Harga (Rp)</label><input name="harga"
                            class="form-control" value="{{ number_format($produk->harga, 0, ',', '.') }}">
                        @error('harga')
                            <p class="mt-2 text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-md-4"><label class="form-label">Stok</label><input name="stock" class="form-control"
                            value="{{ $produk->stock }}">
                        @error('stock')
                            <p class="mt-2 text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-md-4"><label class="form-label">Jenis</label>
                        <select name="jenis" class="form-select">
                            <option {{ $produk->jenis == 'penjualan' ? 'selected' : '' }} value="penjualan">Penjualan
                            </option>
                            <option {{ $produk->jenis == 'penyewaan' ? 'selected' : '' }} value="penyewaan">Penyewaan
                            </option>
                        </select>
                        @error('jenis')
                            <p class="mt-2 text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-12"><label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4">{{ $produk->deskripsi }}</textarea>
                        @error('deskripsi')
                            <p class="mt-2 text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="col-12"><label class="form-label">Ganti Foto Produk</label><input name="gambar"
                            type="file" value="{{ $produk->gambar }}" class="form-control"></div>
                </div>
                <div class="d-flex justify-content-end gap-2 border-top mt-4 pt-3">
                    <a href="{{ route('admin.produk.show', $produk->id) }}" class="btn btn-light">Batal</a>
                    <button class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
    @include('admin.produk.kategori-modal')
@endsection
