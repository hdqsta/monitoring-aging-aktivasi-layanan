<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Project;
use App\Models\User;
use App\Models\RegionMapping;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Pre-flight Check
        $distinctPtlNames = DB::table('projects')
            ->select('ptl_name')
            ->whereNotNull('ptl_name')
            ->distinct()
            ->pluck('ptl_name');

        $distinctRegions = DB::table('projects')
            ->select('pic_sub_bidang')
            ->whereNotNull('pic_sub_bidang')
            ->distinct()
            ->pluck('pic_sub_bidang');

        // Removed PTL Missing check because they will be auto-created during migration

        $missingRegions = [];
        foreach ($distinctRegions as $region) {
            if (trim($region) === '') continue;
            $regionExists = RegionMapping::whereRaw('LOWER(TRIM(pic_sub_bidang_value)) = LOWER(TRIM(?))', [$region])->exists();
            if (!$regionExists) {
                $missingRegions[] = $region;
            }
        }

        if (count($missingRegions) > 0) {
            $msg = "PRE-FLIGHT CHECK FAILED!\n";
            $msg .= "Missing Region Mappings (Add them to `region_mappings` table first):\n" . implode(", ", $missingRegions) . "\n";
            throw new \Exception($msg);
        }

        // 2. Data Migration
        Project::chunkById(200, function ($projects) {
            DB::transaction(function () use ($projects) {
                foreach ($projects as $project) {
                    $updates = [];

                    // Migrate Region First (so we can assign it to PTL)
                    $mappedRegionId = null;
                    if (!empty($project->pic_sub_bidang)) {
                        $mapping = RegionMapping::whereRaw('LOWER(TRIM(pic_sub_bidang_value)) = LOWER(TRIM(?))', [$project->pic_sub_bidang])->first();
                        if ($mapping && $mapping->region_id) {
                            $updates['region_id'] = $mapping->region_id;
                            $mappedRegionId = $mapping->region_id;
                        }
                    }

                    // Migrate PTL & Auto-Create
                    if (!empty($project->ptl_name)) {
                        $user = User::whereRaw('LOWER(TRIM(name)) = LOWER(TRIM(?))', [$project->ptl_name])->first();
                        if (!$user && $mappedRegionId) {
                            $user = User::create([
                                'name' => trim($project->ptl_name),
                                'email' => strtolower(str_replace(' ', '.', trim($project->ptl_name))) . rand(10,99) . '@iconpln.co.id',
                                'password' => \Illuminate\Support\Facades\Hash::make(trim($project->ptl_name)),
                                'role' => 'PTL',
                                'region_id' => $mappedRegionId,
                            ]);
                            Log::info('AUTO-CREATED PTL via Migration: ' . $project->ptl_name);
                        }
                        if ($user) {
                            $updates['ptl_id'] = $user->id;
                        }
                    }

                    if (!empty($updates)) {
                        DB::table('projects')->where('id', $project->id)->update($updates);
                    }
                }
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting this is complex because it loses the mapping.
        // We will just nullify the columns.
        DB::table('projects')->update([
            'ptl_id' => null,
        ]);
    }
};
