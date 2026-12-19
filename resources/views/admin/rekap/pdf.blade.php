<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>BERSERI | Rekapitulasi Laporan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #183529; }
        h1 { font-size: 16px; color: #1A5C38; margin: 0 0 2px; }
        h2 { font-size: 12px; color: #1A5C38; margin: 16px 0 4px; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 4px; }
        th { background: #1A5C38; color: #fff; text-align: left; padding: 5px 6px; font-size: 10px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 4px 6px; vertical-align: top; }
        .right { text-align: right; }
        .box { border: 1px solid #CFE3D5; background: #F4F8F5; padding: 6px 8px; margin-top: 8px; }
    </style>
</head>
<body>
    <h1>BERSERI — Sistem Informasi Pelaporan Sampah dan Permasalahan Lingkungan</h1>
    <div class="muted">Dicetak: {{ $dicetakAt->translatedFormat('d F Y, H:i') }}</div>

    <div class="box">
        <strong>Filter:</strong>
        Kategori: {{ $filters['kategori'] ?? 'Semua' }} &middot;
        Status: {{ isset($filters['status']) ? $statuses[$filters['status']]['label'] : 'Semua' }} &middot;
        Periode: {{ isset($filters['dari']) ? \Carbon\Carbon::parse($filters['dari'])->translatedFormat('d M Y') : 'Awal' }}
        s/d {{ isset($filters['sampai']) ? \Carbon\Carbon::parse($filters['sampai'])->translatedFormat('d M Y') : 'Sekarang' }}
        <br><strong>Total laporan: {{ $total }}</strong>
    </div>

    <h2>Berdasarkan Kategori</h2>
    <table>
        <tr><th>Kategori</th><th class="right" style="width:70px">Jumlah</th></tr>
        @foreach ($perKategori as $k => $n)
            <tr><td>{{ $k }}</td><td class="right">{{ $n }}</td></tr>
        @endforeach
    </table>

    <h2>Berdasarkan Status</h2>
    <table>
        <tr><th>Status</th><th class="right" style="width:70px">Jumlah</th></tr>
        @foreach ($perStatus as $k => $n)
            <tr><td>{{ $statuses[$k]['label'] }}</td><td class="right">{{ $n }}</td></tr>
        @endforeach
    </table>

    <h2>Berdasarkan Periode</h2>
    <table>
        <tr><th>Bulan</th><th class="right" style="width:70px">Jumlah</th></tr>
        @forelse ($perPeriode as $k => $n)
            <tr><td>{{ \Carbon\Carbon::createFromFormat('Y-m-d', $k . '-01')->translatedFormat('F Y') }}</td><td class="right">{{ $n }}</td></tr>
        @empty
            <tr><td colspan="2" class="muted">Tidak ada data.</td></tr>
        @endforelse
    </table>

    <h2>Daftar Laporan</h2>
    <table>
        <tr>
            <th style="width:20px">No</th><th>Kode Tiket</th><th>Kategori</th><th>Lokasi</th><th>Waktu</th><th>Status</th>
        </tr>
        @forelse ($laporans as $i => $l)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $l->kode_tiket }}</td>
                <td>{{ $l->kategori }}</td>
                <td>{{ $l->lokasi }}</td>
                <td>{{ $l->waktu_laporan->translatedFormat('d/m/Y H:i') }}</td>
                <td>{{ $statuses[$l->status]['label'] }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Tidak ada laporan.</td></tr>
        @endforelse
    </table>
</body>
</html>
