<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; color: #212529; font: 12px Arial, sans-serif; }
        .report { max-width: 1200px; margin: 24px auto; padding: 0 24px; }
        .toolbar { display: flex; justify-content: flex-end; margin-bottom: 20px; }
        .toolbar button { border: 0; border-radius: 6px; padding: 10px 16px; background: #0d6efd; color: #fff; font-weight: 600; cursor: pointer; }
        .letterhead { display: flex; align-items: center; gap: 16px; padding: 0 0 16px; border-bottom: 3px double #333; }
        .letterhead img { width: 76px; height: 76px; object-fit: contain; }
        .letterhead h1 { margin: 0 0 5px; font-size: 22px; }
        .letterhead p { margin: 3px 0; color: #495057; }
        .report-title { margin: 22px 0 4px; text-align: center; font-size: 18px; text-transform: uppercase; }
        .subtitle { margin: 0 0 18px; text-align: center; }
        .meta { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 20px; margin: 16px 0; }
        .summary { display: flex; gap: 28px; padding: 12px 14px; margin-bottom: 16px; border: 1px solid #adb5bd; }
        .summary strong { display: block; margin-top: 4px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 7px 8px; border: 1px solid #6c757d; text-align: left; vertical-align: top; }
        th { background: #e9ecef; }
        .text-end { text-align: right; white-space: nowrap; }
        .empty { padding: 18px; text-align: center; }
        .signature { width: 230px; margin: 35px 0 0 auto; text-align: center; }
        .signature-space { height: 60px; }
        @page { size: A4 landscape; margin: 12mm; }
        @media print {
            .report { max-width: none; margin: 0; padding: 0; }
            .toolbar { display: none; }
            thead { display: table-header-group; }
            tr { break-inside: avoid; }
        }
        @media screen and (max-width: 700px) {
            .report { overflow-x: auto; padding: 12px; }
            .letterhead { min-width: 650px; }
            table { min-width: 850px; }
        }
    </style>
</head>
<body>
    <main class="report">
        <div class="toolbar"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button></div>
        <header class="letterhead">
            <img src="{{ asset('images/bunga_piknik_logo.png') }}" alt="Logo Bunga Piknik">
            <div>
                <h1>{{ $pengaturan?->nama_toko ?: 'Bunga Piknik' }}</h1>
                @if ($pengaturan?->alamat)<p>{{ $pengaturan->alamat }}</p>@endif
                @if ($pengaturan?->no_hp)<p>Telepon: {{ $pengaturan->no_hp }}</p>@endif
                @if ($pengaturan?->email)<p>Email: {{ $pengaturan->email }}</p>@endif
            </div>
        </header>
        <h2 class="report-title">Laporan Transaksi</h2>
        <p class="subtitle">Transaksi dengan pembayaran terverifikasi</p>
        <div class="meta">
            <div><strong>Periode:</strong> {{ \Illuminate\Support\Carbon::parse($filter['dari'])->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($filter['sampai'])->format('d M Y') }}</div>
            <div><strong>Jenis transaksi:</strong> {{ $filter['jenis'] === 'semua' ? 'Semua' : ucfirst($filter['jenis']) }}</div>
            <div><strong>Dicetak pada:</strong> {{ now()->format('d M Y, H:i') }}</div>
            <div><strong>Keterangan:</strong> Nilai pendapatan berasal dari total pesanan yang pembayarannya telah diverifikasi.</div>
        </div>
        <section class="summary">
            <div>Jumlah transaksi<strong>{{ $jumlahTransaksi }}</strong></div>
            <div>Total pendapatan<strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></div>
        </section>
        <table>
            <thead><tr><th>No.</th><th>Kode transaksi</th><th>Tanggal</th><th>Pelanggan</th><th>Jenis</th><th>Status pesanan</th><th>Batas pengembalian</th><th class="text-end">Total</th></tr></thead>
            <tbody>
                @forelse ($pesanan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td>{{ $item->pelanggan?->nama ?? '-' }}</td>
                        <td>{{ ucfirst($item->jenis) }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $item->status)) }}</td>
                        <td>{{ $item->jenis === 'penyewaan' ? ($item->tanggal_pengembalian?->format('d M Y') ?? '-') : '-' }}</td>
                        <td class="text-end">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">Tidak ada transaksi terverifikasi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="signature"><div>Dicetak oleh,</div><div class="signature-space"></div><strong>Admin {{ $pengaturan?->nama_toko ?: 'Bunga Piknik' }}</strong></div>
    </main>
</body>
</html>
