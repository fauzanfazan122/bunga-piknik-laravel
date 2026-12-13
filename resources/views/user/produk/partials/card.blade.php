@php($jenisProduk = mb_strtolower($item->jenis))
<article class="card product-card h-100 shadow-sm overflow-hidden">
    <a href="{{ route('produk.show', $item->id) }}" class="product-card-image-link" aria-label="Detail {{ $item->nama }}">
        @if ($item->gambar)
            <img src="{{ asset('storage/' . $item->gambar) }}" class="product-card-image" alt="{{ $item->nama }}" loading="lazy">
        @else
            <div class="product-card-image d-flex align-items-center justify-content-center bg-primary-subtle text-secondary small">Foto belum tersedia</div>
        @endif
    </a>
    <div class="card-body d-flex flex-column">
        @if (($tampilan ?? 'katalog') === 'top')
            <span class="badge bg-primary-subtle text-primary align-self-start mb-2">{{ ucwords($item->kategori) }}</span>
        @else
            <span class="badge {{ $item->stock > 0 ? 'text-bg-success' : 'text-bg-danger' }} align-self-start mb-2">{{ $item->stock > 0 ? 'Tersedia' : 'Habis' }}</span>
        @endif
        <h2 class="h5 fw-semibold">{{ $item->nama }}</h2>
        <p class="text-secondary small flex-grow-1">{{ \Illuminate\Support\Str::limit($item->deskripsi, 105) }}</p>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <strong class="fs-5">Rp {{ number_format($item->harga, 0, ',', '.') }}{{ $jenisProduk === 'penyewaan' ? ' / hari' : '' }}</strong>
            @if (Auth::check() && Auth::user()->role === 'pelanggan')
                <form action="{{ route('keranjang.tambah', $item->id) }}" method="POST">@csrf<input type="hidden" name="jumlah" value="1"><button type="submit" class="btn btn-sm btn-primary" @disabled($item->stock < 1)>{{ $jenisProduk === 'penyewaan' ? 'Sewa' : 'Tambah' }}</button></form>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Masuk untuk pesan</a>
            @endif
        </div>
    </div>
</article>
