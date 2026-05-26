<?php

namespace App\Jobs;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessRetroactiveRegionMapping implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $picSubBidangValue;
    protected $newRegionId;

    public function __construct($picSubBidangValue, $newRegionId)
    {
        $this->picSubBidangValue = $picSubBidangValue;
        $this->newRegionId = $newRegionId;
    }

    public function handle(): void
    {
        Log::info("ProcessRetroactiveRegionMapping started for raw string: {$this->picSubBidangValue} to new region: {$this->newRegionId}");

        // Find PTLs (users with role PTL) whose kpnode matches or who were mapped to this picSubBidangValue, and update their region_id
        $ptls = User::where('role', 'PTL')
            ->where('kpnode', $this->picSubBidangValue)
            ->get();

        foreach ($ptls as $ptl) {
            $ptl->update([
                'region_id' => $this->newRegionId
            ]);
            Log::info("Retroactively updated PTL User ID {$ptl->id} to region ID {$this->newRegionId}");
        }

        Log::info("ProcessRetroactiveRegionMapping completed.");
    }
}
