<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CleanOldNotifications extends Command
{
    protected $signature = 'notifications:clean';
    protected $description = 'Delete read notifications older than 30 days to prevent table bloat';

    public function handle(): int
    {
        $threshold = Carbon::now()->subDays(30);

        $deleted = DB::table('notifications')
            ->whereNotNull('read_at')
            ->where('created_at', '<', $threshold)
            ->delete();

        $this->info("Cleaned {$deleted} old read notifications");
        return 0;
    }
}
