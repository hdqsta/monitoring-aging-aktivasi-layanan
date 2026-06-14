<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Monitoring Aktivasi Layanan — PT PLN ICON PLUS</title>
    <style>
        /* ═══════════════════════════════════════════════
           BASE — dompdf-safe (no flex/grid)
        ═══════════════════════════════════════════════ */
        @page { size: A4 landscape; margin: 12mm 10mm 14mm 10mm; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: helvetica, sans-serif;
            font-size: 8px;
            color: #1e293b;
            background: #ffffff;
        }

        /* ═══════════════════════════════════════════════
           HEADER
        ═══════════════════════════════════════════════ */
        .header-wrap {
            margin-left: 10px;
            margin-right: 10px;
            border-bottom: 3px solid #1d4ed8;
            margin-bottom: 10px;
            padding-bottom: 8px;
        }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-logo-cell { width: 58px; vertical-align: middle; }

        .logo-box {
            width: 50px; height: 50px;
            text-align: center;
        }
        .logo-box img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .header-org-cell { vertical-align: middle; padding-left: 4px; }
        .header-org-name {
            font-size: 15px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 0.3px;
        }
        .header-org-sub { font-size: 8.5px; color: #64748b; margin-top: 2px; }
        .header-org-unit { font-size: 8px; color: #94a3b8; margin-top: 1px; }

        .header-divider-cell { width: 1px; padding: 0 10px; vertical-align: middle; }
        .header-divider { width: 1px; height: 40px; background: #cbd5e1; }

        .header-doc-cell { width: 220px; vertical-align: middle; text-align: right; }
        .header-doc-title {
            font-size: 12px;
            font-weight: bold;
            color: #1e3a8a;
            line-height: 1.3;
        }
        .header-doc-subtitle { font-size: 8px; color: #64748b; margin-top: 3px; }
        .header-doc-date {
            font-size: 7.5px;
            color: #94a3b8;
            margin-top: 4px;
            font-style: italic;
        }

        /* ═══════════════════════════════════════════════
           FILTER INFO BAR
        ═══════════════════════════════════════════════ */
        .filter-bar {
            width: 100%;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 4px 8px;
            margin-bottom: 10px;
            font-size: 7.5px;
            color: #475569;
        }
        .filter-bar-table { width: 100%; border-collapse: collapse; }
        .filter-chip {
            display: inline;
            background: #dbeafe;
            color: #1e40af;
            padding: 1px 5px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 7px;
        }

        /* ═══════════════════════════════════════════════
           SUMMARY CARDS
        ═══════════════════════════════════════════════ */
        .summary-section { margin-bottom: 10px; }
        .summary-table { width: 100%; border-collapse: separate; border-spacing: 6px 0; }
        .card {
            padding: 8px 10px;
            border-radius: 5px;
            text-align: center;
            vertical-align: top;
        }
        .card-blue   { background: #eff6ff; border: 1px solid #bfdbfe; border-top: 3px solid #2563eb; }
        .card-red    { background: #fff1f2; border: 1px solid #fecdd3; border-top: 3px solid #dc2626; }
        .card-green  { background: #f0fdf4; border: 1px solid #bbf7d0; border-top: 3px solid #16a34a; }
        .card-amber  { background: #fffbeb; border: 1px solid #fde68a; border-top: 3px solid #d97706; }
        .card-orange { background: #fff7ed; border: 1px solid #fed7aa; border-top: 3px solid #ea580c; }
        .card-slate  { background: #f8fafc; border: 1px solid #e2e8f0; border-top: 3px solid #64748b; }

        .card-icon   { font-size: 11px; margin-bottom: 2px; }
        .card-label  { font-size: 6.5px; color: #64748b; text-transform: uppercase; letter-spacing: 0.6px; font-weight: bold; }
        .card-value  { font-size: 24px; font-weight: bold; margin-top: 2px; line-height: 1; }
        .card-sub    { font-size: 6.5px; color: #94a3b8; margin-top: 2px; }

        .val-blue   { color: #1d4ed8; }
        .val-red    { color: #dc2626; }
        .val-green  { color: #15803d; }
        .val-amber  { color: #b45309; }
        .val-orange { color: #c2410c; }
        .val-slate  { color: #475569; }

        /* ═══════════════════════════════════════════════
           SECTION HEADER
        ═══════════════════════════════════════════════ */
        .section-header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        .section-title-cell { vertical-align: middle; }
        .section-title {
            font-size: 9px;
            font-weight: bold;
            color: #1e3a8a;
            border-left: 3px solid #2563eb;
            padding-left: 6px;
        }
        .section-count {
            font-size: 7.5px;
            color: #64748b;
            margin-left: 6px;
            font-weight: normal;
        }
        .section-legend-cell { text-align: right; vertical-align: middle; }
        .legend-item {
            display: inline;
            margin-left: 6px;
            font-size: 6.5px;
            color: #475569;
        }
        .legend-dot {
            display: inline;
            font-size: 9px;
        }

        /* ═══════════════════════════════════════════════
           DATA TABLE
        ═══════════════════════════════════════════════ */
        table.data { width: 100%; border-collapse: collapse; }

        table.data thead tr {
            background: #1e3a8a;
        }
        table.data th {
            color: #ffffff;
            font-size: 7px;
            font-weight: bold;
            padding: 5px 5px;
            text-align: left;
            white-space: nowrap;
            border-right: 1px solid #2d4ea6;
        }
        table.data th:last-child { border-right: none; }
        table.data th.center { text-align: center; }

        table.data td {
            border-bottom: 1px solid #f1f5f9;
            border-right: 1px solid #f1f5f9;
            padding: 4px 5px;
            font-size: 7.5px;
            vertical-align: middle;
        }
        table.data td:last-child { border-right: none; }
        table.data tr:nth-child(even) td { background: #f8fafc; }

        /* ── Row level tinting ── */
        .l-ontrack  td { background: #f0fdf4 !important; }
        .l-warning  td { background: #fefce8 !important; }
        .l-critical td { background: #fff7ed !important; }
        .l-overdue  td { background: #fff1f2 !important; }

        table.data tr:nth-child(even).l-ontrack  td { background: #dcfce7 !important; }
        table.data tr:nth-child(even).l-warning  td { background: #fef9c3 !important; }
        table.data tr:nth-child(even).l-critical td { background: #ffedd5 !important; }
        table.data tr:nth-child(even).l-overdue  td { background: #ffe4e6 !important; }

        /* ── No. column ── */
        .col-no { width: 20px; text-align: center; font-size: 7px; color: #94a3b8; }

        /* ── ID Proyek ── */
        .col-id { width: 88px; }
        .project-id { font-size: 7px; font-family: courier, monospace; color: #1e3a8a; }

        /* ── Customer ── */
        .col-customer { width: 105px; }
        .customer-name { font-weight: bold; font-size: 7.5px; }

        /* ── Product ── */
        .col-product { width: 80px; font-size: 7px; }

        /* ── Region ── */
        .col-region { width: 65px; }
        .region-tag {
            display: inline;
            background: #dbeafe;
            color: #1e40af;
            padding: 1px 4px;
            border-radius: 3px;
            font-size: 6.5px;
            font-weight: bold;
        }

        /* ── Status ── */
        .col-status { width: 68px; }
        .status-badge {
            display: inline;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 6.5px;
            font-weight: bold;
            white-space: nowrap;
        }
        .sb-aktivasi     { background: #dbeafe; color: #1e40af; }
        .sb-rtb          { background: #dcfce7; color: #15803d; }
        .sb-cancel       { background: #f1f5f9; color: #64748b; }
        .sb-default      { background: #f1f5f9; color: #475569; }

        /* ── Status PA ── */
        .col-pa { width: 58px; }
        .pa-badge {
            display: inline;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 6.5px;
        }
        .pa-open        { background: #fef3c7; color: #92400e; }
        .pa-onprogress  { background: #dbeafe; color: #1e40af; }
        .pa-bai         { background: #f3e8ff; color: #6b21a8; }
        .pa-done        { background: #dcfce7; color: #15803d; }
        .pa-cancel      { background: #f1f5f9; color: #64748b; }
        .pa-default     { background: #f1f5f9; color: #475569; }

        /* ── Aging ── */
        .col-aging { width: 32px; text-align: center; }
        .aging-val { font-size: 9px; font-weight: bold; }
        .aging-unit { font-size: 6px; color: #94a3b8; }
        .aging-zero { color: #15803d; }

        /* ── Level badge ── */
        .col-level { width: 52px; text-align: center; }
        .badge {
            display: inline;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 6.5px;
            font-weight: bold;
            white-space: nowrap;
        }
        .b-ontrack  { background: #059669; color: #ffffff; }
        .b-warning  { background: #d97706; color: #ffffff; }
        .b-critical { background: #ea580c; color: #ffffff; }
        .b-overdue  { background: #dc2626; color: #ffffff; }

        /* ── Kendala ── */
        .col-kendala { }
        .kendala-text { font-size: 7px; color: #475569; font-style: italic; }
        .kendala-none { color: #94a3b8; }

        /* ═══════════════════════════════════════════════
           FOOTER
        ═══════════════════════════════════════════════ */
        .footer-wrap {
            margin-top: 10px;
            padding-top: 6px;
            border-top: 2px solid #e2e8f0;
        }
        .footer-table { width: 100%; border-collapse: collapse; }
        .footer-left { font-size: 7px; color: #94a3b8; vertical-align: middle; }
        .footer-center { text-align: center; font-size: 7px; color: #64748b; vertical-align: middle; font-style: italic; }
        .footer-right { text-align: right; font-size: 7px; color: #94a3b8; vertical-align: middle; }
        .footer-doc-ref { font-weight: bold; color: #1e3a8a; }

        /* ── Confidential stamp ── */
        .confidential {
            display: inline;
            border: 1px solid #dc2626;
            color: #dc2626;
            padding: 1px 5px;
            border-radius: 2px;
            font-size: 6.5px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        /* ═══════════════════════════════════════════════
           SIGNATURE SECTION
        ═══════════════════════════════════════════════ */
        .sig-section {
            width: 100%;
            margin-top: 25px;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        .sig-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sig-table td {
            border: none !important;
            background: none !important;
            padding: 0 !important;
        }

        /* ═══════════════════════════════════════════════
           PAGE BREAK HELPER
        ═══════════════════════════════════════════════ */
        .page-break { page-break-before: always; }
    </style>
</head>
<body>

    {{-- ══════════════════════════════════════════════
         HEADER
    ══════════════════════════════════════════════ --}}
    <div class="header-wrap">
        <table class="header-table">
            <tr>
                <td class="header-logo-cell">
                    <div class="logo-box">
                        <img src="{{ public_path('images/logo/icon.png') }}" alt="SIMONA" />
                    </div>
                </td>
                <td class="header-org-cell">
                    <div class="header-org-name">SIMONA</div>
                    <div class="header-org-sub">Sistem Monitoring dan Aging</div>
                    <div class="header-org-unit">PT PLN ICON PLUS — SBU Regional Sumbagsel</div>
                </td>
                <td class="header-divider-cell">
                    <div class="header-divider"></div>
                </td>
                <td class="header-doc-cell">
                    <div class="header-doc-title">LAPORAN MONITORING<br>PROYEK AKTIVASI LAYANAN</div>
                    <div class="header-doc-subtitle">Laporan Komprehensif — Semua Wilayah</div>
                    <div class="header-doc-date">
                        Digenerate: {{ now()->timezone('Asia/Jakarta')->format('d F Y, H:i') }} WIB
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ══════════════════════════════════════════════
         SUMMARY CARDS
    ══════════════════════════════════════════════ --}}
    @php
        $onTrack  = count(array_filter($projects, fn($p) => $p['aging_level'] === 'On Track'));
        $warning  = count(array_filter($projects, fn($p) => $p['aging_level'] === 'Warning'));
        $critical = count(array_filter($projects, fn($p) => $p['aging_level'] === 'Critical'));
    @endphp

    <div class="summary-section">
        <table class="summary-table">
            <tr>
                <td class="card card-blue" style="width:16.6%">
                    <div class="card-label">Total Proyek</div>
                    <div class="card-value val-blue">{{ $total }}</div>
                    <div class="card-sub">Semua data aktif &amp; selesai</div>
                </td>
                <td class="card card-green" style="width:16.6%">
                    <div class="card-label">Selesai</div>
                    <div class="card-value val-green">{{ $selesai }}</div>
                    <div class="card-sub">Tingkat penyelesaian {{ $rate }}%</div>
                </td>
                <td class="card card-slate" style="width:16.6%">
                    <div class="card-label">On Track</div>
                    <div class="card-value val-slate">{{ $onTrack }}</div>
                    <div class="card-sub">Dalam batas SLA normal</div>
                </td>
                <td class="card card-amber" style="width:16.6%">
                    <div class="card-label">Perlu Perhatian</div>
                    <div class="card-value val-amber">{{ $warning }}</div>
                    <div class="card-sub">Mendekati batas SLA</div>
                </td>
                <td class="card card-orange" style="width:16.6%">
                    <div class="card-label">Kritis</div>
                    <div class="card-value val-orange">{{ $critical }}</div>
                    <div class="card-sub">Melebihi batas SLA</div>
                </td>
                <td class="card card-red" style="width:16.6%">
                    <div class="card-label">Overdue</div>
                    <div class="card-value val-red">{{ $overdue }}</div>
                    <div class="card-sub">Memerlukan eskalasi segera</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ══════════════════════════════════════════════
         SECTION HEADER + LEGEND
    ══════════════════════════════════════════════ --}}
    <table class="section-header">
        <tr>
            <td class="section-title-cell">
                <span class="section-title">
                    Detail Proyek
                    <span class="section-count">({{ $total }} data · urut berdasarkan tanggal terbaru)</span>
                </span>
            </td>
            <td class="section-legend-cell">
                <span class="legend-item"><span class="legend-dot" style="color:#059669">●</span> On Track</span>
                <span class="legend-item"><span class="legend-dot" style="color:#d97706">●</span> Perlu Perhatian</span>
                <span class="legend-item"><span class="legend-dot" style="color:#ea580c">●</span> Kritis</span>
                <span class="legend-item"><span class="legend-dot" style="color:#dc2626">●</span> Overdue</span>
            </td>
        </tr>
    </table>

    {{-- ══════════════════════════════════════════════
         DATA TABLE
    ══════════════════════════════════════════════ --}}
    <table class="data">
        <thead>
            <tr>
                <th style="width:20px" class="center">No</th>
                <th style="width:88px">ID Proyek</th>
                <th style="width:105px">Nama Customer</th>
                <th style="width:80px">Produk / Layanan</th>
                <th style="width:65px">Wilayah</th>
                <th style="width:68px">Status Instalasi</th>
                <th style="width:58px">Status PA</th>
                <th style="width:32px" class="center">Aging</th>
                <th style="width:52px" class="center">Level</th>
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

                // Status badge class
                $statusUpper = strtoupper($p['status'] ?? '');
                $statusBadgeClass = match(true) {
                    str_contains($statusUpper, 'AKTIVASI')     => 'sb-aktivasi',
                    str_contains($statusUpper, 'READY')        => 'sb-rtb',
                    str_contains($statusUpper, 'CANCEL')       => 'sb-cancel',
                    str_contains($statusUpper, 'SELESAI')      => 'sb-rtb',
                    default                                    => 'sb-default',
                };

                // PA badge class
                $paUpper = strtoupper($p['pa_status'] ?? '');
                $paBadgeClass = match(true) {
                    str_contains($paUpper, 'OPEN')        => 'pa-open',
                    str_contains($paUpper, 'ON PROGRESS') => 'pa-onprogress',
                    str_contains($paUpper, 'BAI')         => 'pa-bai',
                    str_contains($paUpper, 'DONE')        => 'pa-done',
                    str_contains($paUpper, 'CANCEL')      => 'pa-cancel',
                    default                               => 'pa-default',
                };

                $isSelesai = strtolower($p['status'] ?? '') === 'selesai';
                $noKendala = in_array($p['kendala'], ['-', null, '', 'Tidak Ada Kendala']);
            @endphp
            <tr class="{{ $levelClass }}">
                <td class="col-no">{{ $i + 1 }}</td>
                <td class="col-id">
                    <span class="project-id">{{ $p['project_number'] }}</span>
                </td>
                <td class="col-customer">
                    <span class="customer-name">{{ $p['customer_name'] }}</span>
                </td>
                <td class="col-product">{{ $p['product_name'] }}</td>
                <td class="col-region">
                    <span class="region-tag">{{ $p['region_name'] }}</span>
                </td>
                <td class="col-status">
                    <span class="status-badge {{ $statusBadgeClass }}">{{ $p['status'] }}</span>
                </td>
                <td class="col-pa">
                    <span class="pa-badge {{ $paBadgeClass }}">{{ $p['pa_status'] }}</span>
                </td>
                <td class="col-aging" style="text-align:center">
                    @if($isSelesai)
                        <span class="aging-val aging-zero">—</span>
                    @else
                        <span class="aging-val" style="color:{{ $badgeClass === 'b-overdue' ? '#dc2626' : ($badgeClass === 'b-critical' ? '#c2410c' : ($badgeClass === 'b-warning' ? '#b45309' : '#374151')) }}">
                            {{ $p['aging_days'] }}
                        </span><br>
                        <span class="aging-unit">hari</span>
                    @endif
                </td>
                <td class="col-level">
                    <span class="badge {{ $badgeClass }}">{{ $p['aging_level'] }}</span>
                </td>
                <td class="col-kendala">
                    @if($noKendala)
                        <span class="kendala-text kendala-none">Tidak ada kendala</span>
                    @else
                        <span class="kendala-text">{{ $p['kendala'] }}</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ══════════════════════════════════════════════
         SIGNATURE (Tanda Tangan)
    ══════════════════════════════════════════════ --}}
    <div class="sig-section">
        <table class="sig-table">
            <tr>
                <td style="width: 75%; border: none;"></td>
                <td style="width: 25%; text-align: center; border: none; font-size: 8px; color: #1e293b;">
                    <div>Palembang, {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}</div>
                    <div style="font-weight: bold; margin-top: 4px; text-transform: uppercase; font-size: 8px;">Manager SBU Regional Sumbagsel</div>
                    <div style="height: 50px; margin: 4px 0;">
                        <img src="{{ public_path('images/TTD.png') }}" style="height: 50px; width: auto;" alt="TTD Manager" />
                    </div>
                    <div style="font-weight: bold; font-size: 8px; text-decoration: underline; letter-spacing: 0.5px;">MANAGER REGIONAL</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ══════════════════════════════════════════════
         FOOTER
    ══════════════════════════════════════════════ --}}
    <div class="footer-wrap">
        <table class="footer-table">
            <tr>
                <td class="footer-left" style="width:40%">
                    <span class="confidential">CONFIDENTIAL</span>
                    &nbsp; Dokumen ini bersifat rahasia. Hanya untuk penggunaan internal.
                </td>
                <td class="footer-center" style="width:30%">
                    SIMONA — Sistem Monitoring dan Aging<br>
                    <span class="footer-doc-ref">PT PLN ICON PLUS — SBU Regional Sumbagsel</span>
                </td>
                <td class="footer-right" style="width:30%">
                    Generated: {{ now()->timezone('Asia/Jakarta')->format('d F Y, H:i:s') }} WIB
                </td>
            </tr>
        </table>
    </div>

</body>
</html>