<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectCleanupController extends Controller
{
    public function index()
    {
        $regions = \App\Models\Region::withCount('projects')
            ->orderBy('name')
            ->get()
            ->map(function ($region) {
                return (object)[
                    'pic_sub_bidang' => $region->name,
                    'project_count' => $region->projects_count
                ];
            });

        return view('project-cleanup.index', compact('regions'));
    }

    public function getProjects($picSubBidang)
    {
        $originalName = base64_decode($picSubBidang);
        
        $region = \App\Models\Region::where('name', $originalName)->first();

        if (!$region) {
            return response()->json([]);
        }

        $projects = Project::where('region_id', $region->id)
            ->select('id', 'project_number', 'customer_name')
            ->get();

        return response()->json($projects);
    }

    public function update(Request $request, $picSubBidang)
    {
        // Decode base64 untuk mendapatkan nama asli
        $originalName = base64_decode($picSubBidang);

        $region = \App\Models\Region::where('name', $originalName)->first();

        if (!$region) {
            return redirect()->route('project-cleanup.index')->with('error', 'Wilayah tidak ditemukan');
        }

        // Ambil proyek yang dipilih untuk dihapus
        $projectIds = $request->input('project_ids', []);

        if (empty($projectIds)) {
            return redirect()->route('project-cleanup.index')->with('error', 'Pilih setidaknya satu proyek untuk dihapus');
        }

        Project::whereIn('id', $projectIds)->delete();

        return redirect()->route('project-cleanup.index')->with('success', 'Proyek berhasil dihapus dari wilayah');
    }

    public function destroy($picSubBidang)
    {
        // Decode base64 untuk mendapatkan nama asli
        $originalName = base64_decode($picSubBidang);

        $region = \App\Models\Region::where('name', $originalName)->first();

        if (!$region) {
            return redirect()->route('project-cleanup.index')->with('error', 'Wilayah tidak ditemukan');
        }

        // Ambil semua proyek dengan region_id ini
        $projects = Project::where('region_id', $region->id)->get();

        // Hitung jumlah proyek
        $count = $projects->count();

        // Hapus semua proyek
        $projects->each->delete();

        return redirect()->route('project-cleanup.index')->with('success', "$count proyek berhasil dihapus dari wilayah");
    }
}
