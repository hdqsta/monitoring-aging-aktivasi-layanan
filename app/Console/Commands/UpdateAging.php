<?php

namespace App\Console\Commands;

use App\Models\Project;
use Illuminate\Console\Command;

class UpdateAging extends Command
{
    protected $signature = 'aging:update';
    protected $description = 'Update aging_days and aging_level for all projects';

    public function handle()
    {
        $count = 0;
        Project::chunk(100, function ($projects) use (&$count) {
            foreach ($projects as $project) {
                $project->save();
                $count++;
            }
        });

        $this->info("Updated {$count} projects");
        return 0;
    }
}
