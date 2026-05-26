<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Monitoring Aktivasi Layanan</title>
    <style>
        /* dompdf-friendly CSS — hindari flex/grid, gunakan table-based layout */
        @page { size: A4 landscape; margin: 10mm; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: helvetica, sans-serif; font-size: 8.5px; color: #1f2937; }

        /* ── Header ── */
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; border-bottom: 2px solid #1e40af; padding-bottom: 10px; }
        .header-logo  { width: 50px; }
        .logo-circle  { width: 42px; height: 42px; background: #1e40af; border-radius: 21px; text-align: center; padding-top: 8px; color: white; font-size: 11px; font-weight: bold; }
        .header-org   { font-size: 15px; font-weight: bold; color: #1e3a8a; }
        .header-sub   { font-size: 10px; color: #6b7280; margin-top: 2px; }
        .header-right { text-align: right; }
        .header-title { font-size: 13px; font-weight: bold; }
        .header-date  { font-size: 9px; color: #6b7280; margin-top: 3px; }

        /* ── Summary cards (4-kolom via table) ── */
        .summary-table { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin-bottom: 16px; }
        .summary-card  { background: #f3f4f6; padding: 10px 12px; border-radius: 6px; text-align: center; border: 1px solid #e5e7eb; }
        .summary-label { font-size: 8px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; }
        .summary-value { font-size: 22px; font-weight: bold; margin-top: 2px; }
        .c-red   { color: #dc2626; }
        .c-green { color: #16a34a; }
        .c-blue  { color: #2563eb; }

        /* ── Data table ── */
        .section-title { font-size: 10px; font-weight: bold; margin-bottom: 6px; color: #374151; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #1e3a8a; color: white; font-size: 7.5px; font-weight: bold; padding: 5px 5px; text-align: left; white-space: nowrap; }
        table.data td { border-bottom: 1px solid #e5e7eb; padding: 4px 5px; font-size: 7.5px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f9fafb; }

        /* Aging level row colors */
        .l-ontrack td { background: #d1fae5 !important; }
        .l-warning  td { background: #fef3c7 !important; }
        .l-critical td { background: #fed7aa !important; }
        .l-overdue  td { background: #fee2e2 !important; }

        /* Aging level badge */
        .badge { display: inline; padding: 1px 5px; border-radius: 3px; font-size: 7px; font-weight: bold; }
        .b-ontrack  { background: #059669; color: white; }
        .b-warning  { background: #d97706; color: white; }
        .b-critical { background: #ea580c; color: white; }
        .b-overdue  { background: #dc2626; color: white; }

        /* Footer */
        .footer { margin-top: 14px; padding-top: 8px; border-top: 1px solid #e5e7eb; text-align: center; font-size: 7.5px; color: #9ca3af; }
    </style>
</head>
<body>

    {{-- Header --}}
    <table class="header-table">
        <tr>
            <td class="header-logo">
                <div class="logo-circle">PLN</div>
            </td>
            <td>
                <div class="header-org">PT PLN ICON PLUS</div>
                <div class="header-sub">SBU Regional Sumbagsel</div>
            </td>
            <td class="header-right">
                <div class="header-title">Laporan Monitoring Proyek Aktivasi Layanan</div>
                <div class="header-date">Digenerate: {{ now()->timezone('Asia/Jakarta')->format('d F Y, H:i') }} WIB</div>
            </td>
        </tr>
    </table>

    {{-- Summary Cards --}}
    <table class="summary-table">
        <tr>
            <td class="summary-card">
                <div class="summary-label">Total Proyek</div>
                <div class="summary-value c-blue">{{ $total }}</div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Overdue</div>
                <div class="summary-value c-red">{{ $overdue }}</div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Selesai</div>
                <div class="summary-value c-green">{{ $selesai }}</div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Tingkat Penyelesaian</div>
                <div class="summary-value c-green">{{ $rate }}%</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Detail Proyek ({{ $total }} data)</div>

    {{-- Data Table — array access, bukan object accessor --}}
    <table class="data">
        <thead>
            <tr>
                <th style="width:22px">No</th>
                <th style="width:90px">ID Proyek</th>
                <th style="width:100px">Customer</th>
                <th style="width:80px">Produk</th>
                <th style="width:65px">Wilayah</th>
                <th style="width:58px">Status</th>
                <th style="width:58px">Status PA</th>
                <th style="width:35px; text-align:center">Aging</th>
                <th style="width:48px; text-align:center">Level</th>
                <th>Kendala Terakhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $i => $p)
            @php
                $levelClass = match($p['aging_level']) {
                    'Overdue'  => 'l-overdue',
                    'Critical' => 'l-critical',
                    'Warning'  => 'l-warning',
                    default    => 'l-ontrack',
                };
                $badgeClass = match($p['aging_level']) {
                    'Overdue'  => 'b-overdue',
                    'Critical' => 'b-critical',
                    'Warning'  => 'b-warning',
                    default    => 'b-ontrack',
                };
            @endphp
            <tr class="{{ $levelClass }}">
                <td style="text-align:center">{{ $i + 1 }}</td>
                <td>{{ $p['project_number'] }}</td>
                <td>{{ $p['customer_name'] }}</td>
                <td>{{ $p['product_name'] }}</td>
                <td>{{ $p['region_name'] }}</td>
                <td>{{ $p['status'] }}</td>
                <td>{{ $p['pa_status'] }}</td>
                <td style="text-align:center">{{ $p['aging_days'] }}</td>
                <td style="text-align:center">
                    <span class="badge {{ $badgeClass }}">{{ $p['aging_level'] }}</span>
                </td>
                <td>{{ $p['kendala'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generated {{ now()->timezone('Asia/Jakarta')->format('d F Y H:i:s') }} WIB &mdash;
        Sistem Monitoring Aging Aktivasi Layanan &mdash; PT PLN ICON PLUS SBU Regional Sumbagsel
    </div>

</body>
</html>