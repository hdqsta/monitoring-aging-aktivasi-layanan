<?php

namespace App\Console\Commands;

use App\Helpers\AgingHelper;
use App\Models\Project;
use App\Models\RegionMapping;
use App\Models\User;
use App\Notifications\AgingWarningNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class UpdateAging extends Command
{
    protected $signature = 'aging:update';
    protected $description = 'Update aging_days and aging_level for all projects, and send notifications for level escalations';

    /**
     * Level hierarchy for comparison.
     * Higher index = more severe.
     */
    private const LEVEL_HIERARCHY = [
        'On Track' => 0,
        'Warning' => 1,
        'Critical' => 2,
        'Overdue' => 3,
    ];

    public function handle(): int
    {
        $settings = AgingHelper::getSettings();
        $this->info("Aging thresholds — Warning: {$settings->warning_days}d, Critical: {$settings->critical_days}d, Overdue: {$settings->overdue_days}d");

        // Pre-load all region mappings: [pic_sub_bidang_value => region_id]
        $regionMappings = RegionMapping::allMappings();

        // Pre-load Staff Aktivasi users grouped by region_id
        $staffByRegion = User::where('role', 'Staff Aktivasi')
            ->whereNotNull('region_id')
            ->get()
            ->groupBy('region_id');

        // Pre-load PTL users indexed by ptl_name
        $ptlByName = User::where('role', 'PTL')
            ->whereNotNull('ptl_name')
            ->where('ptl_name', '!=', '')
            ->get()
            ->groupBy('ptl_name');

        $updatedCount = 0;
        $notifiedCount = 0;

        Project::chunk(100, function ($projects) use (&$updatedCount, &$notifiedCount, $regionMappings, $staffByRegion, $ptlByName) {
            foreach ($projects as $project) {
                // Save triggers aging recalculation in Project::boot()
                $project->save();
                $updatedCount++;

                // Skip projects that are completed or have no aging data
                if ($project->status === 'Selesai' || empty($project->created_on)) {
                    continue;
                }

                $currentLevel = $project->aging_level;
                $lastNotified = $project->last_notified_level;

                // Only notify if level escalated (not On Track, and higher than last notified)
                if ($currentLevel === 'On Track') {
                    continue;
                }

                $currentRank = self::LEVEL_HIERARCHY[$currentLevel] ?? 0;
                $lastRank = self::LEVEL_HIERARCHY[$lastNotified] ?? 0;

                if ($currentRank <= $lastRank) {
                    // Level stagnant or decreased — no new notification
                    continue;
                }

                // Determine recipients
                $recipients = collect();

                // Staff Aktivasi: match via region_mappings
                $picSubBidang = $project->pic_sub_bidang;
                if ($picSubBidang && isset($regionMappings[$picSubBidang])) {
                    $regionId = $regionMappings[$picSubBidang];
                    if (isset($staffByRegion[$regionId])) {
                        $recipients = $recipients->merge($staffByRegion[$regionId]);
                    }
                }

                // PTL: match via ptl_name
                $ptlName = $project->ptl_name;
                if ($ptlName && isset($ptlByName[$ptlName])) {
                    $recipients = $recipients->merge($ptlByName[$ptlName]);
                }

                // Deduplicate by user id
                $recipients = $recipients->unique('id');

                if ($recipients->isEmpty()) {
                    continue;
                }

                // Send notification
                Notification::send(
                    $recipients,
                    new AgingWarningNotification($project, $currentLevel, $project->aging_days)
                );

                // Update last_notified_level without triggering model events
                Project::withoutEvents(function () use ($project, $currentLevel) {
                    $project->updateQuietly(['last_notified_level' => $currentLevel]);
                });

                $notifiedCount++;
            }
        });

        $this->info("Updated {$updatedCount} projects, sent notifications for {$notifiedCount} projects");
        return 0;
    }
}
