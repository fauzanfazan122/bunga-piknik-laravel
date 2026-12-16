@extends('user.layouts.app')
@section('content')
    <section class="home-hero rounded-5 overflow-hidden mb-5">
        <div class="row g-0 align-items-stretch">
            <div class="col-lg-6 home-hero-copy d-flex flex-column justify-content-center p-4 p-md-5">
                <span class="home-eyebrow">Bunga Piknik · Bunga & kebutuhan acara</span>
                <h1 class="display-4 fw-bold mt-3 mb-3">Bawa keindahan bunga ke momen istimewa.</h1>
                <p class="fs-5 text-secondary mb-4">Temukan rangkaian bunga segar dan pilihan bouquet untuk melengkapi hari
                    yang ingin Anda kenang.</p>
                <div class="row g-2">
                    <div class="col-6 d-grid">
                        <a href="{{ route('produk') }}" class="btn btn-primary">
                            Jelajahi katalog
                        </a>
                    </div>
                    <div class="col-6 d-grid">
                        <a href="{{ route('produk', ['jenis' => 'penyewaan']) }}" class="btn btn-outline-primary">
                            Lihat pilihan sewa
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 home-hero-visual ">
                <img src="https://images.unsplash.com/photo-1523693916903-027d144a2b7d?auto=format&amp;fit=crop&amp;w=1800&amp;q=85"
                    alt="Rangkaian bouquet mawar merah muda dan putih" class="home-hero-image" fetchpriority="high">
            </div>
        </div>
    </section>

    <section class="home-benefits row g-3 mb-5" aria-label="Keunggulan Bunga Piknik">
        <div class="col-md-4">
            <div class="home-benefit-card h-100">
                <span class="home-benefit-icon" aria-hidden="true"><i class="bi bi-flower2"></i></span>
                <div>
                    <h2 class="h6 fw-semibold mb-1">Rangkaian penuh perhatian</h2>
                    <p class="text-secondary mb-0">Pilihan bunga untuk menyampaikan rasa dengan cara yang indah.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="home-benefit-card h-100">
                <span class="home-benefit-icon" aria-hidden="true"><i class="bi bi-gift"></i></span>
                <div>
                    <h2 class="h6 fw-semibold mb-1">Siap menjadi hadiah</h2>
                    <p class="text-secondary mb-0">Temukan bucket yang cocok untuk hari spesial dan orang tersayang.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="home-benefit-card h-100">
                <span class="home-benefit-icon" aria-hidden="true"><i class="bi bi-calendar-heart"></i></span>
                <div>
                    <h2 class="h6 fw-semibold mb-1">Pilihan sewa acara</h2>
                    <p class="text-secondary mb-0">Jelajahi bouquet dan kebutuhan bunga untuk acara Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div><span class="home-section-kicker">PILIHAN UNTUK ANDA</span>
                <h2 class="h2 fw-bold mb-0">Rangkaian populer</h2>
            </div><a href="{{ route('produk') }}" class="fw-semibold text-decoration-none">Lihat semua produk</a>
        </div>
        <div class="row g-3">
            @forelse ($produk as $item)
                <div class="col-12 col-sm-6 col-xl-3">@include('user.produk.partials.card', ['item' => $item, 'tampilan' => 'top'])</div>
            @empty
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <p class="mb-0">Produk akan segera tersedia.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <section class="home-rental-cta rounded-5 overflow-hidden mb-5">
        <div class="row g-0 align-items-stretch">
            <div class="col-lg-7 p-4 p-lg-5 d-flex flex-column justify-content-center"><span
                    class="badge text-bg-primary align-self-start mb-3">UNTUK ACARA SPESIAL</span>
                <h2 class="display-6 fw-bold">Satu sentuhan bunga, suasana yang berbeda.</h2>
                <p class="text-secondary fs-5 mb-4">Lihat pilihan bouquet sewa untuk pernikahan, pemotretan, dan perayaan
                    Anda. Biaya antar akan dikonfirmasi admin sebelum pembayaran.</p>
                <a href="{{ route('produk', ['jenis' => 'penyewaan']) }}" class="btn btn-primary align-self-start">Jelajahi
                    pilihan sewa</a>
            </div>
            <div class="col-lg-5 home-rental-visual"><img
                    src="https://images.unsplash.com/photo-1680563899402-26c3a712831f?auto=format&amp;fit=crop&amp;w=1200&amp;q=85"
                    alt="Bucket mawar merah muda yang dibungkus kertas" class="home-rental-image" loading="lazy"></div>
        </div>
    </section>

    <section class="home-reviews mb-5" aria-labelledby="judulUlasan">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div text-center>
                <span class="home-section-kicker">TESTIMONI</span>
                <h2 class="h2 fw-bold mb-0" id="judulUlasan">Ulasan dari pelanggan</h2>
            </div>
            <span class="small text-secondary">Ulasan pesanan yang sudah selesai</span>
        </div>
        @if ($ulasanTerbaru->isNotEmpty())
            <div class="ulasan-carousel">
                <div class="ulasan-track {{ $ulasanTerbaru->count() >= 3 ? 'ulasan-track-berjalan' : '' }}">
                    @foreach ([false, true] as $salinan)
                        @if (!$salinan || $ulasanTerbaru->count() >= 3)
                            <div class="ulasan-group" @if ($salinan) aria-hidden="true" @endif>
                                @foreach ($ulasanTerbaru as $ulasan)
                                    <article class="card home-review-card h-100">
                                        <div class="card-body d-flex flex-column p-4">
                                            <div class="text-warning mb-3"
                                                aria-label="{{ $ulasan->bintang }} dari 5 bintang">
                                                @for ($bintang = 1; $bintang <= 5; $bintang++)
                                                    <i
                                                        class="bi {{ $bintang <= $ulasan->bintang ? 'bi-star-fill' : 'bi-star' }}"></i>
                                                @endfor
                                            </div>
                                            <p class="home-review-message mb-4">“{{ $ulasan->pesan }}”</p>
                                            <div class="mt-auto">
                                                <div class="fw-semibold">
                                                    {{ $ulasan->pesanan?->pelanggan?->nama ?? 'Pelanggan' }}</div>
                                                <div class="small text-secondary">{{ $ulasan->created_at->format('d M Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-body text-center text-secondary py-5">Ulasan pelanggan akan tampil di sini.</div>
            </div>
        @endif
    </section>
@endsection
