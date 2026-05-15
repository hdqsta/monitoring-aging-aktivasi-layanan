<?php

namespace App\Jobs;

use App\Models\Project;
use App\Models\AgingSetting;
use App\Models\Region;
use App\Models\ReportDownload;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Spatie\Browsershot\Browsershot;
use Maatwebsite\Excel\Excel;

class GeneratePdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 600; // 10 minutes

    public function __construct(
        public int $reportDownloadId,
        public ?string $startDate = null,
        public ?string $endDate = null,
        public ?int $regionId = null
    ) {}

    public function handle(Excel $excel): void
    {
        $reportDownload = ReportDownload::find($this->reportDownloadId);
        if (!$reportDownload) return;

        $reportDownload->update(['status' => 'processing']);

        try {
            // Base query with temporal filter
            $baseQuery = Project::query()
                ->when($this->regionId, fn($q) => $q->where('region_id', $this->regionId))
                ->when($this->startDate, fn($q) => $q->whereDate('created_on', '>=', $this->startDate))
                ->when($this->endDate, fn($q) => $q->whereDate('created_on', '<=', $this->endDate));

            // COUNT INSIDE JOB - not in controller (prevents race condition)
            $count = $baseQuery->count();

            // Guard: >500 rows -> CSV fallback
            if ($count > 500) {
                $format = 'csv';
                $this->generateCsv($baseQuery, $reportDownload);
            } else {
                $format = 'pdf';
                $this->generatePdf($baseQuery, $reportDownload);
            }

            // Update with actual format
            $reportDownload->update([
                'status' => 'completed',
                'format' => $format
            ]);
        } catch (\Throwable $e) {
            $reportDownload->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
        }
    }

    private function generatePdf($baseQuery, ReportDownload $reportDownload): void
    {
        $projects = $baseQuery->with(['region', 'latestNote'])
            ->orderBy('created_on', 'desc')
            ->get();

        $agingSettings = AgingSetting::first() ?? (object)[
            'warning_days' => 30, 'critical_days' => 60, 'overdue_days' => 90
        ];

        $regions = Region::where('is_active', true)->orderBy('name')->get();

        // Inline styles - NO external CSS
        $html = view('reports.all_projects_pdf', compact(
            'projects', 'agingSettings', 'regions'
        ))->render();

        // FIX: timeout(120) because default 30s is not enough for 500 rows
        $pdf = Browsershot::html($html)
            ->format('A4')
            ->landscape()
            ->margins(10, 10, 10, 10)
            ->timeout(120)
            ->pdf();

        // FIX: Save to LOCAL (private) disk, NOT public
        \Storage::disk('local')->put('reports/' . $reportDownload->filename, $pdf);
    }

    private function generateCsv($baseQuery, ReportDownload $reportDownload): void
    {
        $projects = $baseQuery->with(['region', 'latestNote'])
            ->orderBy('created_on', 'desc')
            ->get();

        $export = new class($projects) implements \Maatwebsite\Excel\Concerns\FromCollection {
            public function __construct(public $projects) {}
            public function collection()
            {
                return $this->projects->map(fn($p) => [
                    'ID Proyek' => $p->project_number,
                    'Customer' => $p->customer_name,
                    'Produk' => $p->product_name,
                    'Wilayah' => $p->region->name ?? '-',
                    'Status' => $p->status,
                    'Status PA' => $p->pa_status,
                    'Aging (Hari)' => $p->aging_days,
                    'Level' => $p->aging_level,
                    'Kendala Terakhir' => $p->latestNote->notes ?? '-',
                ]);
            }
        };

        // Save to LOCAL disk
        $excel = new \Maatwebsite\Excel\Excel;
        $excel->store($export, 'reports/' . $reportDownload->filename, 'local');
    }
}