@extends('user.layouts.app')

@section('content')
    <div class="row g-4">
        <aside class="col-lg-3 col-xl-2">
            <form action="{{ route('produk') }}" method="GET" class="card shadow-sm position-sticky catalog-filters">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-secondary fw-semibold mb-3">Kategori Produk</h2>
                    <a href="{{ route('produk', array_filter(['jenis' => $filter['jenis'] ?? null])) }}"
                        class="btn {{ empty($filter['kategori']) ? 'btn-primary' : 'btn-light' }} w-100 text-start mb-2">Semua Produk</a>
                    @foreach ($kategori as $itemKategori)
                        <button type="submit" name="kategori" value="{{ $itemKategori->nama }}"
                            class="btn {{ ($filter['kategori'] ?? '') === $itemKategori->nama ? 'btn-primary' : 'btn-light' }} w-100 text-start mb-2">
                            {{ ucwords($itemKategori->nama) }} <span class="float-end">{{ $itemKategori->produk_count }}</span>
                        </button>
                    @endforeach

                    <hr>
                    <h2 class="h6 text-uppercase text-secondary fw-semibold mb-3">Jenis</h2>
                    <select name="jenis" class="form-select mb-4" onchange="this.form.submit()">
                        <option value="" @selected(empty($filter['jenis']))>Semua jenis</option>
                        <option value="penjualan" @selected(($filter['jenis'] ?? '') === 'penjualan')>Pembelian</option>
                        <option value="penyewaan" @selected(($filter['jenis'] ?? '') === 'penyewaan')>Penyewaan</option>
                    </select>

                    <h2 class="h6 text-uppercase text-secondary fw-semibold mb-3">Rentang Harga</h2>
                    @php($rentangHarga = [
                        'di_bawah_100000' => 'Di bawah Rp 100.000',
                        '100000_300000' => 'Rp 100.000 – Rp 300.000',
                        'di_atas_300000' => 'Di atas Rp 300.000'
                    ])
                    @foreach ($rentangHarga as $nilai => $label)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="harga" id="harga_{{ $nilai }}"
                                value="{{ $nilai }}" @checked(($filter['harga'] ?? '') === $nilai) onchange="this.form.submit()">
                            <label class="form-check-label small" for="harga_{{ $nilai }}">{{ $label }}</label>
                        </div>
                    @endforeach
                    @if (!empty($filter['harga']))
                        <a href="{{ route('produk', array_filter(['jenis' => $filter['jenis'] ?? null, 'kategori' => $filter['kategori'] ?? null])) }}"
                            class="small d-inline-block mt-2">Hapus filter harga</a>
                    @endif
                    @if (!empty($filter['cari']))
                        <input type="hidden" name="cari" value="{{ $filter['cari'] }}">
                    @endif
                </div>
            </form>
        </aside>

        <section class="col-lg-9 col-xl-10">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <div>
                    <h1 class="h2 fw-bold mb-1">{{ ($filter['jenis'] ?? '') === 'penyewaan' ? 'Produk Sewa' : 'Katalog Produk' }}</h1>
                    <p class="text-secondary mb-0">Menampilkan {{ $produk->firstItem() ?? 0 }}–{{ $produk->lastItem() ?? 0 }} dari {{ $produk->total() }} produk</p>
                </div>
                <form action="{{ route('produk') }}" method="GET" class="d-flex align-items-center gap-2">
                    @foreach (['cari', 'kategori', 'jenis', 'harga'] as $field)
                        @if (!empty($filter[$field]))
                            <input type="hidden" name="{{ $field }}" value="{{ $filter[$field] }}">
                        @endif
                    @endforeach
                    <label for="urutkan" class="small text-secondary text-nowrap">Urutkan:</label>
                    <select id="urutkan" name="urutkan" class="form-select" onchange="this.form.submit()">
                        <option value="terbaru" @selected(($filter['urutkan'] ?? 'terbaru') === 'terbaru')>Terbaru</option>
                        <option value="harga_terendah" @selected(($filter['urutkan'] ?? '') === 'harga_terendah')>Harga terendah</option>
                        <option value="harga_tertinggi" @selected(($filter['urutkan'] ?? '') === 'harga_tertinggi')>Harga tertinggi</option>
                    </select>
                </form>
            </div>

            <div class="row g-3">
                @forelse ($produk as $item)
                    <div class="col-md-6 col-xl-4">
                        @include('user.produk.partials.card', ['item' => $item, 'tampilan' => 'katalog'])
                    </div>
                @empty
                    <div class="col-12"><div class="card"><div class="card-body text-center py-5"><h2 class="h5">Produk tidak ditemukan</h2><p class="text-secondary">Ubah filter atau kata pencarian Anda.</p><a href="{{ route('produk') }}" class="btn btn-outline-primary">Hapus filter</a></div></div></div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $produk->links('pagination::bootstrap-5') }}
            </div>
        </section>
    </div>
@endsection
