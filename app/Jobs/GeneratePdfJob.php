<?php

namespace App\Jobs;

use App\Models\AgingSetting;
use App\Models\Project;
use App\Models\Region;
use App\Models\ReportDownload;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Excel;

class GeneratePdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 300;

    public function __construct(
        public int $reportDownloadId,
        public ?string $startDate = null,
        public ?string $endDate = null,
        public ?int $regionId = null
    ) {}

    public function handle(Excel $excel): void
    {
        ini_set('memory_limit', '512M');

        $reportDownload = ReportDownload::find($this->reportDownloadId);
        if (!$reportDownload) return;

        $reportDownload->update(['status' => 'processing']);

        try {
            // Hitung aging_days sekali via SQL (bukan PHP accessor per-baris)
            $today = now()->timezone('Asia/Jakarta')->toDateString();

            $baseQuery = Project::query()
                ->select([
                    'projects.id', 'projects.project_number', 'projects.customer_name', 'projects.product_name',
                    'projects.region_id', 'projects.status', 'projects.pa_status', 'projects.created_on',
                    DB::raw("DATEDIFF('{$today}', projects.created_on) as aging_days_raw"),
                ])
                ->when($this->regionId,  fn($q) => $q->where('projects.region_id', $this->regionId))
                ->when($this->startDate, fn($q) => $q->whereDate('projects.created_on', '>=', $this->startDate))
                ->when($this->endDate,   fn($q) => $q->whereDate('projects.created_on', '<=', $this->endDate));

            // COUNT di job (prevent race condition)
            $count = $baseQuery->count();

            // Guard: >500 rows → CSV fallback
            if ($count > 500) {
                $format = 'csv';
                $this->generateCsv($baseQuery, $reportDownload, $excel, $today);
            } else {
                $format = 'pdf';
                $this->generatePdf($baseQuery, $reportDownload, $today);
            }

            $newFilename = preg_replace('/\.pdf$/', '.' . $format, $reportDownload->filename);

            $reportDownload->update([
                'status'   => 'completed',
                'format'   => $format,
                'filename' => $newFilename,
            ]);
        } catch (\Throwable $e) {
            $reportDownload->update([
                'status'        => 'failed',
                'error_message' => mb_substr($e->getMessage(), 0, 500),
            ]);
        }
    }

    /**
     * Tentukan aging level berdasarkan aging days (tanpa memanggil accessor per-baris)
     */
    private function resolveLevel(int $days, string $status, $settings): string
    {
        if ($status === 'Selesai') return 'On Track';
        if ($days <= $settings->warning_days)  return 'On Track';
        if ($days <= $settings->critical_days) return 'Warning';
        if ($days <= $settings->overdue_days)  return 'Critical';
        return 'Overdue';
    }

    private function generatePdf($baseQuery, ReportDownload $reportDownload, string $today): void
    {
        // Load hanya kolom yang dibutuhkan + eager load region & latestNote
        $rows = $baseQuery
            ->with([
                'region:id,name',
                'latestNote',
            ])
            ->orderBy('projects.created_on', 'desc')
            ->get();

        // Ambil aging settings sekali
        $settings = AgingSetting::first() ?? (object)[
            'warning_days' => 30, 'critical_days' => 60, 'overdue_days' => 90,
        ];

        // Pre-process data ke array biasa (cepat, tidak perlu magic accessor saat rendering)
        $projects = $rows->map(function ($p) use ($settings) {
            $agingDays = (int) ($p->aging_days_raw ?? 0);
            if ($p->status === 'Selesai') $agingDays = 0;

            return [
                'no'            => 0, // akan diisi saat render
                'project_number'=> $p->project_number ?? '-',
                'customer_name' => $p->customer_name  ?? '-',
                'product_name'  => $p->product_name   ?? '-',
                'region_name'   => $p->region->name   ?? '-',
                'status'        => $p->status          ?? '-',
                'pa_status'     => $p->pa_status       ?? '-',
                'aging_days'    => $agingDays,
                'aging_level'   => $this->resolveLevel($agingDays, $p->status ?? '', $settings),
                'kendala'       => $p->latestNote->kendala ?? '-',
            ];
        })->values()->toArray();

        // Summary counts (hitung dari array, bukan query lagi)
        $total    = count($projects);
        $overdue  = count(array_filter($projects, fn($p) => $p['aging_level'] === 'Overdue'));
        $selesai  = count(array_filter($projects, fn($p) => $p['status'] === 'Selesai'));
        $rate     = $total > 0 ? round($selesai / $total * 100, 1) : 0;

        $html = view('reports.all_projects_pdf', compact(
            'projects', 'total', 'overdue', 'selesai', 'rate'
        ))->render();

        // dompdf options yang lebih cepat
        $pdf = Pdf::loadHTML($html)
            ->setPaper('a4', 'landscape')
            ->setOption('defaultFont', 'helvetica')       // skip font lookup overhead
            ->setOption('isHtml5ParserEnabled', false)    // HTML4 parser lebih cepat
            ->setOption('isFontSubsettingEnabled', false) // skip font subsetting
            ->setOption('isRemoteEnabled', false)         // block remote assets
            ->setOption('dpi', 96);                       // default 72, tapi 96 lebih akurat

        \Storage::disk('local')->put('reports/' . $reportDownload->filename, $pdf->output());
    }

    private function generateCsv($baseQuery, ReportDownload $reportDownload, Excel $excel, string $today): void
    {
        $rows = $baseQuery
            ->with([
                'region:id,name',
                'latestNote',
            ])
            ->orderBy('projects.created_on', 'desc')
            ->get();

        $settings = AgingSetting::first() ?? (object)[
            'warning_days' => 30, 'critical_days' => 60, 'overdue_days' => 90,
        ];

        $export = new class($rows, $settings, [$this, 'resolveLevel'])
            implements \Maatwebsite\Excel\Concerns\FromCollection,
                       \Maatwebsite\Excel\Concerns\WithHeadings
        {
            public function __construct(
                public $rows,
                public $settings,
                public $levelFn
            ) {}

            public function headings(): array
            {
                return [
                    'ID Proyek', 'Customer', 'Produk', 'Wilayah',
                    'Status', 'Status PA', 'Aging (Hari)', 'Level', 'Kendala Terakhir',
                ];
            }

            public function collection()
            {
                return $this->rows->map(function ($p) {
                    $agingDays = (int) ($p->aging_days_raw ?? 0);
                    if ($p->status === 'Selesai') $agingDays = 0;
                    $level = ($this->levelFn)($agingDays, $p->status ?? '', $this->settings);

                    return [
                        $p->project_number,
                        $p->customer_name,
                        $p->product_name,
                        $p->region->name   ?? '-',
                        $p->status,
                        $p->pa_status,
                        $agingDays,
                        $level,
                        $p->latestNote->kendala ?? '-',
                    ];
                });
            }
        };

        $csvFilename = preg_replace('/\.pdf$/', '.csv', $reportDownload->filename);
        $excel->store($export, 'reports/' . $csvFilename, 'local', \Maatwebsite\Excel\Excel::CSV);
    }
}