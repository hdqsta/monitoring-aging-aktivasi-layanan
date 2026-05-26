# Manager PDF Reporting (DFD 8.0) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Create PDF/CSV export for Manager role dengan async queue, temporal filtering, row limit guards, dan secure delivery.

**Architecture:**
- ReportController dispatch job, Job determine actual format
- Reports stored on LOCAL (private) disk, served via authenticated controller only
- ReportDownload table track job status + auto-cleanup old files
- Inline styles - no external CSS dependencies

**Tech Stack:** Laravel 12, spatie/browsershot + puppeteer, maatwebsite/excel, Laravel Queues.

**Prerequisites:**
- Node.js + Puppeteer
- Linux: libnss3, chromium-browser
- Queue worker: `php artisan queue:work`

---

## File Structure

| File | Responsibility |
|------|----------------|
| `app/Models/Project.php` | Add latestNote() |
| `app/Models/ReportDownload.php` | Track status + filename |
| `app/Jobs/GeneratePdfJob.php` | Async generation dengan row count di dalam job |
| `app/Console/Commands/CleanupOldReports.php` | Delete reports >7 days |
| `app/Http/Controllers/ReportController.php` | Dispatch job + serve file |
| `resources/views/reports/all_projects_pdf.blade.php` | PDF template |
| `routes/web.php` | Export + download routes |

---

## Task 1: Add latestNote Relation

**Files:**
- Modify: `app/Models/Project.php`

- [ ] **Step 1: Add latestNote()**

```php
public function latestNote()
{
    return $this->hasOne(NoteWeekly::class)->latestOfMany();
}
```

- [ ] **Step 2: Commit**

```bash
git add app/Models/Project.php
git commit -m "feat: add latestNote relation"
```

---

## Task 2: Create ReportDownload Table (with Index)

**Files:**
- Create: `database/migrations/2026_05_15_000000_create_report_downloads_table.php`

- [ ] **Step 1: Create migration dengan index**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('filename');
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->enum('format', ['pdf', 'csv'])->nullable();
            $table->string('error_message')->nullable();
            $table->timestamps();

            // Index untuk prevent full table scan
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_downloads');
    }
};
```

- [ ] **Step 2: Create ReportDownload model**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportDownload extends Model
{
    protected $fillable = ['user_id', 'filename', 'status', 'format', 'error_message'];

    protected $casts = ['status' => 'string', 'format' => 'string'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

- [ ] **Step 3: Commit**

```bash
php artisan migrate
git add database/migrations/*_create_report_downloads_table.php app/Models/ReportDownload.php
git commit -m "feat: add ReportDownload model with index"
```

---

## Task 3: Add Browsershot + Puppeteer

**Files:**
- Modify: `composer.json`

- [ ] **Step 1: Add package**

```bash
composer require spatie/browsershot:^5.0
npm install puppeteer
```

- [ ] **Step 2: Commit**

```bash
git add composer.json composer.lock package.json package-lock.json
git commit -m "feat: add spatie/browsershot and puppeteer"
```

---

## Task 4: Create GeneratePdfJob (Fixed)

**Files:**
- Create: `app/Jobs/GeneratePdfJob.php`
- Modify: `app/Http/Controllers/ReportController.php`

- [ ] **Step 1: Create GeneratePdfJob dengan format determination DI DALAM job**

```php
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
    public int $timeout = 600; // 10 menit - higher dari Browsershot timeout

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
            // Base query dengan temporal filter
            $baseQuery = Project::query()
                ->when($this->regionId, fn($q) => $q->where('region_id', $this->regionId))
                ->when($this->startDate, fn($q) => $q->whereDate('created_on', '>=', $this->startDate))
                ->when($this->endDate, fn($q) => $q->whereDate('created_on', '<=', $this->endDate));

            // HITUNG DI SINI - bukan di controller (prevent race condition)
            $count = $baseQuery->count();

            // Guard: >500 rows → CSV
            if ($count > 500) {
                $format = 'csv';
                $this->generateCsv($baseQuery, $reportDownload);
            } else {
                $format = 'pdf';
                $this->generatePdf($baseQuery, $reportDownload);
            }

            // Update dengan format actual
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

        // FIX: timeout(120) karena default 30 detik tidak cukup untuk 500 rows
        $pdf = Browsershot::html($html)
            ->format('A4')
            ->landscape()
            ->margins(10, 10, 10, 10)
            ->timeout(120) // Puppeteer timeout - higher dari default 30s
            ->pdf();

        // FIX: Simpan ke LOCAL (private) disk, BUKAN public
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

        // Simpan ke LOCAL disk
        $excel = new \Maatwebsite\Excel\Excel;
        $excel->store($export, 'reports/' . $reportDownload->filename, 'local');
    }
}
```

- [ ] **Step 2: Modify ReportController (tidak perlu pre-count)**

```php
<?php

namespace App\Http\Controllers;

use App\Jobs\GeneratePdfJob;
use App\Models\ReportDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function exportManagerPdf(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'region_id' => 'nullable|exists:regions,id',
        ]);

        $user = auth()->user();
        $regionId = $request->region_id ?? $user->region_id;

        // Generate filename dulu
        $filename = 'Laporan_Monitoring_' . now()->format('Y-m-d_His') . '.pdf';

        // Insert dengan status pending - format di-null (akan di-set oleh job)
        $reportDownload = ReportDownload::create([
            'user_id' => $user->id,
            'filename' => $filename,
            'status' => 'pending',
            'format' => null, // akan diisi sama job
        ]);

        // Dispatch job - job yang tentukan format actual
        GeneratePdfJob::dispatch(
            $reportDownload->id,
            $request->start_date,
            $request->end_date,
            $regionId
        );

        return back()->with('status', 'Laporan sedang dibuat. Refresh untuk download.');
    }

    public function downloadPdf(ReportDownload $reportDownload)
    {
        // Guard: hanya owner yang bisa download
        if ($reportDownload->user_id !== auth()->id()) {
            abort(403);
        }

        if ($reportDownload->status !== 'completed') {
            return back()->with('error', 'Laporan belum selesai.');
        }

        // FIX: Ambil dari LOCAL disk
        $path = 'reports/' . $reportDownload->filename;

        if (!Storage::disk('local')->exists($path)) {
            abort(404);
        }

        // Determine content type based on format
        $contentType = $reportDownload->format === 'csv'
            ? 'text/csv'
            : 'application/pdf';

        return Storage::disk('local')->download($path, $reportDownload->filename, [
            'Content-Type' => $contentType
        ]);
    }

    public function myReports()
    {
        $reports = ReportDownload::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reports.my', compact('reports'));
    }
}
```

- [ ] **Step 3: Commit**

```bash
git add app/Jobs/GeneratePdfJob.php app/Http/Controllers/ReportController.php
git commit -m "feat: add GeneratePdfJob with local storage and format determination in job"
```

---

## Task 5: Create CleanupOldReports Command

**Files:**
- Create: `app/Console/Commands/CleanupOldReports.php`
- Modify: `routes/console.php` (register scheduler)

- [ ] **Step 1: Create command**

```php
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupOldReports extends Command
{
    protected $signature = 'reports:cleanup {--days=7 : Delete reports older than this many days}';
    protected $description = 'Delete reports older than specified days';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        // Delete database records
        $oldReports = \App\Models\ReportDownload::where('created_at', '<', $cutoff)->get();

        $count = 0;
        foreach ($oldReports as $report) {
            // Delete file from local disk
            $path = 'reports/' . $report->filename;
            if (Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }
            $report->delete();
            $count++;
        }

        $this->info("Deleted {$count} old reports.");
        return Command::SUCCESS;
    }
}
```

- [ ] **Step 2: Register scheduler**

```php
// Di routes/console.php
use Illuminate\Support\Facades\Schedule;

Schedule->command('reports:cleanup --days=7')->daily();
```

- [ ] **Step 3: Commit**

```bash
git add app/Console/Commands/CleanupOldReports.php routes/console.php
git commit -m "feat: add cleanup command for old reports (7 days retention)"
```

---

## Task 6: Add Routes

**Files:**
- Modify: `routes/web.php`

- [ ] **Step 1: Add routes**

```php
// Dalam Manager middleware group
Route::get('/executive/export-pdf', [ReportController::class, 'exportManagerPdf'])->name('executive.export-pdf');
Route::get('/executive/reports', [ReportController::class, 'myReports'])->name('executive.reports');
Route::get('/executive/reports/{reportDownload}/download', [ReportController::class, 'downloadPdf'])->name('executive.reports.download');
```

- [ ] **Step 2: Commit**

```bash
git add routes/web.php
git commit -m "feat: add export and download routes"
```

---

## Task 7: Create My Reports View

**Files:**
- Create: `resources/views/reports/my.blade.php`

- [ ] **Step 1: Create view**

```blade.php
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('executive.export-pdf') }}" class="mb-6">
                        <div class="grid grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium">Start Date</label>
                                <input type="date" name="start_date" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">End Date</label>
                                <input type="date" name="end_date" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Wilayah</label>
                                <select name="region_id" class="mt-1 block w-full rounded border-gray-300">
                                    <option value="">Semua Wilayah</option>
                                    @foreach($regions ?? [] as $region)
                                        <option value="{{ $region->id }}">{{ $region->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                                    Generate Laporan
                                </button>
                            </div>
                        </div>
                    </form>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Format</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reports as $report)
                            <tr>
                                <td class="px-6 py-4">{{ $report->created_at->format('d F Y H:i') }}</td>
                                <td class="px-6 py-4 uppercase">{{ $report->format ?? '...' }}</td>
                                <td class="px-6 py-4">
                                    @switch($report->status)
                                        @case('pending') <span class="text-yellow-600">Menunggu</span> @break
                                        @case('processing') <span class="text-blue-600">Diproses</span> @break
                                        @case('completed') <span class="text-green-600">Selesai</span> @break
                                        @case('failed') <span class="text-red-600">Gagal: {{ $report->error_message }}</span> @break
                                    @endswitch
                                </td>
                                <td class="px-6 py-4">
                                    @if($report->status === 'completed')
                                        <a href="{{ route('executive.reports.download', $report) }}" class="text-blue-600 hover:underline">Download</a>
                                    @else
                                        <button onclick="location.reload()" class="text-gray-400">Refresh</button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada laporan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
```

- [ ] **Step 2: Commit**

```bash
git add resources/views/reports/my.blade.php
git commit -m "feat: add my reports view"
```

---

## Task 8: Create PDF Blade Template (Inline Styles)

**Files:**
- Create: `resources/views/reports/all_projects_pdf.blade.php`

- [ ] **Step 1: Create blade dengan inline styles**

```blade.php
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
```

- [ ] **Step 2: Commit**

```bash
git add resources/views/reports/all_projects_pdf.blade.php
git commit -m "feat: add PDF template with inline styles"
```

---

## Task 9: Add Navigation + Linux Dependencies

**Files:**
- Modify: `resources/views/layouts/navigation.blade.php`

- [ ] **Step 1: Add navigation link**

```html
@if(Auth::user()->role === 'Manager')
<x-nav-link href="{{ route('executive.reports') }}">
    {{ __('Laporan Saya') }}
</x-nav-link>
@endif
```

- [ ] **Step 2: Linux dependencies (for server admin)**

```bash
# Ubuntu/Debian
sudo apt-get update
sudo apt-get install -y libnss3 libatk-bridge2.0-0 libx11-xcb1 libgbm-dev chromium-browser
```

- [ ] **Step 3: Commit**

```bash
git add resources/views/layouts/navigation.blade.php
git commit -m "feat: add reports link in navigation"
```

---

## Summary

| Task | Files |
|------|-------|
| 1 | `app/Models/Project.php` |
| 2 | `ReportDownload.php` + migration with index |
| 3 | `composer.json` |
| 4 | `GeneratePdfJob.php` + `ReportController.php` (local disk, job determines format) |
| 5 | `CleanupOldReports.php` + scheduler |
| 6 | `routes/web.php` |
| 7 | `reports/my.blade.php` |
| 8 | `all_projects_pdf.blade.php` |
| 9 | `navigation.blade.php` |

## Verification Checklist

- [ ] Reports stored on LOCAL disk (not public)
- [ ] Format determined INSIDE job (no race condition)
- [ ] Browsershot timeout(120) configured
- [ ] No file_get_contents with wildcard
- [ ] Composite index on (user_id, created_at)
- [ ] Cleanup command runs daily (7 day retention)
- [ ] Queue worker running
- [ ] Inline CSS - no external dependencies