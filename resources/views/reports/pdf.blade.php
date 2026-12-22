<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan sewa {{ $report->property->name }} {{ $report->monthLabel() }}</title>
    {{-- DomPDF tidak mendukung flexbox atau grid, jadi tata letaknya memakai tabel. --}}
    <style>
        @page { margin: 52px 56px; }
        body { font-family: Helvetica, sans-serif; font-size: 12px; line-height: 1.5; color: #12332d; }
        h1 { font-size: 26px; line-height: 1.2; margin: 34px 0 2px; }
        table { border-collapse: collapse; }
        .brand { font-size: 15px; font-weight: bold; color: #1c4a40; border-bottom: 3px solid #1c4a40; padding-bottom: 10px; }
        .month { font-size: 15px; margin: 0 0 24px; }
        .draft { background: #fdf0cd; border-left: 5px solid #f5c24a; padding: 9px 13px; margin-bottom: 22px; font-weight: bold; }
        .facade { background: #0d2c26; border-collapse: separate; border-spacing: 6px; margin-bottom: 6px; }
        .facade td { width: 13px; height: 17px; background: #24574b; }
        .facade td.lit { background: #f5c24a; }
        .facade td.none { background: #0d2c26; }
        .soft { color: #4c665e; }
        .data { width: 100%; margin-top: 26px; }
        .data th, .data td { text-align: left; vertical-align: top; padding: 11px 0; border-bottom: 1px solid #cbd9d2; }
        .data th { width: 34%; font-weight: normal; color: #4c665e; }
        .data .big { font-size: 17px; font-weight: bold; }
        .debt { color: #ab3526; }
        .foot { margin-top: 30px; font-size: 10px; }
    </style>
</head>
<body>
    @php($total = $report->property->total_units)
    @php($columns = (int) ceil($total / 4))

    <div class="brand">Teduh Properti</div>
    <h1>Laporan sewa {{ $report->property->name }}</h1>
    <p class="month">{{ $report->monthLabel() }}, {{ $report->property->city }}</p>

    @if ($report->isDraft())
        <div class="draft">DRAFT: angka di laporan ini belum final dan masih bisa berubah.</div>
    @endif

    <table class="facade">
        @for ($row = 0; $row < 4; $row++)
            <tr>
                @for ($column = 1; $column <= $columns; $column++)
                    @php($unit = $row * $columns + $column)
                    <td class="{{ $unit > $total ? 'none' : ($unit <= $report->occupied_units ? 'lit' : '') }}"></td>
                @endfor
            </tr>
        @endfor
    </table>
    <div class="soft">Kotak kuning menunjukkan jumlah unit terisi, bukan nomor unit.</div>

    <table class="data">
        <tr><th>Tingkat hunian</th><td><span class="big">{{ $report->occupancyPercent() }}%</span><br>{{ $report->occupied_units }} dari {{ $total }} unit terisi</td></tr>
        <tr><th>Sewa diterima</th><td class="big">{{ App\Support\Format::rupiah($report->rent_collected) }}</td></tr>
        <tr><th>Tunggakan pada akhir bulan</th><td class="big {{ $report->rent_outstanding > 0 ? 'debt' : '' }}">{{ App\Support\Format::rupiah($report->rent_outstanding) }}</td></tr>
        <tr><th>Status</th><td>{{ $report->status->label() }}</td></tr>
        <tr><th>Catatan</th><td>{!! nl2br(e($report->notes ?? 'Tidak ada catatan.')) !!}</td></tr>
    </table>

    <p class="foot soft">Dibuat {{ now()->translatedFormat('j F Y, H.i') }} WIB dari aplikasi laporan sewa Teduh Properti.</p>
</body>
</html>
