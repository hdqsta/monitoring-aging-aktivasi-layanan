<?php

namespace App\Http\Controllers;

use App\Models\RegionMapping;
use App\Models\UnmappedRegionLog;
use App\Models\Region;
use App\Jobs\ProcessRetroactiveRegionMapping;
use Illuminate\Http\Request;

class RegionMappingController extends Controller
{
    public function index()
    {
        $unmappedLogs = UnmappedRegionLog::orderBy('last_seen_at', 'desc')->get();
        $mappings = RegionMapping::with('region')->orderBy('pic_sub_bidang_value')->get();
        $regions = Region::orderBy('name')->get();

        return view('region-mappings.index', compact('unmappedLogs', 'mappings', 'regions'));
    }

    // Resolve Action (No Queue Job)
    public function store(Request $request)
    {
        $request->validate([
            'raw_string' => 'required|string|max:80',
            'region_id' => 'required|exists:regions,id',
        ]);

        $rawString = $request->raw_string;

        // Create the mapping
        RegionMapping::updateOrCreate(
            ['pic_sub_bidang_value' => trim($rawString)],
            ['region_id' => $request->region_id]
        );

        // Remove from log
        UnmappedRegionLog::where('raw_string', trim($rawString))->delete();

        return redirect()->route('region-mappings.index')
            ->with('success', "Berhasil memetakan '{$rawString}'. Silakan informasikan Officer untuk mengimpor ulang data terkait.");
    }

    // Redirect Action (With Queue Job)
    public function update(Request $request, $id)
    {
        $request->validate([
            'region_id' => 'required|exists:regions,id',
        ]);

        $mapping = RegionMapping::findOrFail($id);
        $oldRegionId = $mapping->region_id;
        $newRegionId = $request->region_id;

        if ($oldRegionId != $newRegionId) {
            $mapping->update(['region_id' => $newRegionId]);

            // Dispatch retroactive mapping job
            ProcessRetroactiveRegionMapping::dispatch($mapping->pic_sub_bidang_value, $newRegionId);

            return redirect()->route('region-mappings.index')
                ->with('success', "Pemetaan '{$mapping->pic_sub_bidang_value}' berhasil diubah. Pemindahan retroaktif proyek sedang diproses di latar belakang.");
        }

        return redirect()->route('region-mappings.index');
    }
}
