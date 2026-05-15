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