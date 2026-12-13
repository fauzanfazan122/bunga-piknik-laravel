<div class="admin-pie-layout">
    <div class="admin-pie-chart" role="img" aria-label="Komposisi {{ $totalProdukGrafik }} item terjual berdasarkan produk"
        style="background: {{ $pieGradient }}"></div>
    @if (count($produkGrafik))
        <ul class="admin-pie-legend">
            @foreach ($produkGrafik as $item)
                <li>
                    <span class="admin-pie-swatch" style="background-color: {{ $item['warna'] }}"></span>
                    <span class="admin-pie-name" title="{{ $item['nama'] }}">{{ $item['nama'] }}</span>
                    <span class="admin-pie-value">{{ number_format($item['jumlah'], 0, ',', '.') }} <small>({{ $item['persentase'] }}%)</small></span>
                </li>
            @endforeach
        </ul>
    @else
        <div class="text-secondary small">Belum ada produk dengan transaksi terverifikasi.</div>
    @endif
</div>
