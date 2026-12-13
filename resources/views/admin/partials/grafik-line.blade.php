<section class="card admin-card h-100">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div>
            <h3 class="h6 fw-semibold mb-1">{{ $judul }}</h3>
            <span class="small text-secondary">{{ $deskripsi }}</span>
        </div>
        <span class="small fw-semibold">Rp {{ number_format($nilaiGrafik, 0, ',', '.') }}</span>
    </div>
    <div class="card-body">
        @php($titikSvg = collect($titikGrafik)->map(fn ($titik) => $titik['x'] . ',' . $titik['y'])->implode(' '))
        <div class="admin-chart">
            <svg class="admin-line-chart" viewBox="0 0 700 230" role="img"
                aria-labelledby="judulGrafikPendapatan deskripsiGrafikPendapatan" preserveAspectRatio="none">
                <title id="judulGrafikPendapatan">{{ $judul }}</title>
                <desc id="deskripsiGrafikPendapatan">Grafik garis pendapatan terverifikasi untuk {{ $deskripsi }}.</desc>
                <defs>
                    <linearGradient id="areaPendapatan" x1="0" x2="0" y1="0" y2="1">
                        <stop offset="0%" stop-color="var(--app-primary)" stop-opacity="0.28"></stop>
                        <stop offset="100%" stop-color="var(--app-primary)" stop-opacity="0.01"></stop>
                    </linearGradient>
                </defs>
                <g class="admin-chart-grid">
                    @foreach ([38, 78, 118, 158, 198] as $posisiY)
                        <line x1="40" y1="{{ $posisiY }}" x2="660" y2="{{ $posisiY }}"></line>
                    @endforeach
                </g>
                @if (count($titikGrafik) > 1)
                    <polygon class="admin-chart-area" points="{{ $titikSvg }} 660,198 40,198"></polygon>
                @endif
                <polyline class="admin-chart-line" pathLength="1000" points="{{ $titikSvg }}"></polyline>
                @foreach ($titikGrafik as $titik)
                    <circle class="admin-chart-point" cx="{{ $titik['x'] }}" cy="{{ $titik['y'] }}" r="4">
                        <title>{{ $titik['tanggal'] }}: Rp {{ number_format($titik['jumlah'], 0, ',', '.') }}</title>
                    </circle>
                @endforeach
            </svg>
            <div class="admin-chart-labels">
                @foreach ($titikGrafik as $titik)
                    @if ($titik['tampilkan_label'])<span title="{{ $titik['tanggal'] }}">{{ $titik['label'] }}</span>@endif
                @endforeach
            </div>
        </div>
    </div>
</section>
