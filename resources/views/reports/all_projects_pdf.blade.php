<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Monitoring Aktivasi Layanan</title>
    <style>
        /* Inline styles - NO external CSS */
        @page { size: A4 landscape; margin: 10mm; }
        * { box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, sans-serif; font-size: 9px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #1e40af; padding-bottom: 15px; }
        .logo { width: 60px; height: 60px; background: #1e40af; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
        .header-title h1 { font-size: 18px; color: #1e3a8a; margin: 0; }
        .header-title p { font-size: 12px; color: #6b7280; margin: 5px 0 0 0; }
        .header-right { text-align: right; }
        .header-right h2 { font-size: 16px; margin: 0; }
        .header-right p { font-size: 11px; color: #6b7280; margin: 5px 0 0 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #d1d5db; padding: 4px 6px; text-align: left; }
        th { background: #374151; color: white; font-weight: 600; font-size: 8px; }
        .aging-on-track { background: #d1fae5; }
        .aging-warning { background: #fef3c7; }
        .aging-critical { background: #fed7aa; }
        .aging-overdue { background: #fecaca; }
        .summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 25px; }
        .summary-card { background: #f3f4f6; padding: 15px; border-radius: 8px; text-align: center; }
        .summary-card h3 { font-size: 11px; color: #6b7280; margin: 0 0 5px 0; }
        .summary-card .value { font-size: 24px; font-weight: bold; }
        .text-red-600 { color: #dc2626; }
        .text-green-600 { color: #16a34a; }
        .footer { margin-top: 20px; padding-top: 10px; border-top: 1px solid #e5e7eb; text-align: center; font-size: 9px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">PLN</div>
        <div class="header-title">
            <h1>PT PLN ICON PLUS</h1>
            <p>SBU Regional Sumbagsel</p>
        </div>
        <div class="header-right">
            <h2>Laporan Monitoring Proyek Aktivasi Layanan</h2>
            <p>Periode: {{ now()->format('d F Y') }}</p>
        </div>
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <h3>Total Proyek</h3>
            <div class="value">{{ $projects->count() }}</div>
        </div>
        <div class="summary-card">
            <h3>Overdue</h3>
            <div class="value text-red-600">{{ $projects->filter(fn($p) => $p->aging_level === 'Overdue')->count() }}</div>
        </div>
        <div class="summary-card">
            <h3>Selesai</h3>
            <div class="value text-green-600">{{ $projects->filter(fn($p) => $p->status === 'Selesai')->count() }}</div>
        </div>
        <div class="summary-card">
            <h3>Tingkat Penyelesaian</h3>
            <div class="value text-green-600">{{ $projects->count() > 0 ? round($projects->where('status', 'Selesai')->count() / $projects->count() * 100, 1) : 0 }}%</div>
        </div>
    </div>

    <h3 style="font-size: 12px; margin-bottom: 10px;">Detail Proyek</h3>
    <table>
        <thead>
            <tr>
                <th style="width:30px">No</th>
                <th>ID Proyek</th>
                <th>Customer</th>
                <th>Produk</th>
                <th>Wilayah</th>
                <th>Status</th>
                <th>Status PA</th>
                <th>Aging</th>
                <th>Level</th>
                <th>Kendala Terakhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $i => $p)
            @php $cls = match($p->aging_level) { 'On Track'=>'aging-on-track', 'Warning'=>'aging-warning', 'Critical'=>'aging-critical', 'Overdue'=>'aging-overdue', default=>'' }; @endphp
            <tr class="{{ $cls }}">
                <td>{{ $i+1 }}</td>
                <td>{{ $p->project_number ?? '-' }}</td>
                <td>{{ $p->customer_name ?? '-' }}</td>
                <td>{{ $p->product_name ?? '-' }}</td>
                <td>{{ $p->region->name ?? '-' }}</td>
                <td>{{ $p->status ?? '-' }}</td>
                <td>{{ $p->pa_status ?? '-' }}</td>
                <td>{{ $p->aging_days }}</td>
                <td>{{ $p->aging_level }}</td>
                <td>{{ $p->latestNote->notes ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generated: {{ now()->format('d F Y H:i:s') }} | Sistem Monitoring Aging Aktivasi Layanan
    </div>
</body>
</html>