<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function index()
    {
        // Ambil unique pic_sub_bidang dari details JSON di projects
        // Ambil semua proyek, lalu ekstrak pic_sub_bidang dari details
        $projects = Project::whereNotNull('details')
            ->get();

        $picSubBidangs = $projects
            ->map(function ($project) {
                return $project->details['pic_sub_bidang'] ?? null;
            })
            ->filter()
            ->unique()
            ->values()
            ->sortBy(function ($item) {
                return is_string($item) ? strtolower($item) : $item;
            });

        return view('regions.index', compact('picSubBidangs'));
    }

    public function getProjects($picSubBidang)
    {
        $originalName = base64_decode($picSubBidang);

        $projects = Project::whereJsonContains('details->pic_sub_bidang', $originalName)
            ->select('id', 'project_number', 'customer_name')
            ->get();

        return response()->json($projects);
    }

    public function update(Request $request, $picSubBidang)
    {
        // Decode base64 untuk mendapatkan nama asli
        $originalName = base64_decode($picSubBidang);

        // Ambil proyek dengan pic_sub_bidang ini
        $projects = Project::whereJsonContains('details->pic_sub_bidang', $originalName)->get();

        if ($projects->isEmpty()) {
            return redirect()->route('regions.index')->with('error', 'Wilayah tidak ditemukan');
        }

        // Ambil proyek yang dipilih untuk dihapus
        $projectIds = $request->input('project_ids', []);

        if (empty($projectIds)) {
            return redirect()->route('regions.index')->with('error', 'Pilih setidaknya satu proyek untuk dihapus');
        }

        Project::whereIn('id', $projectIds)->delete();

        return redirect()->route('regions.index')->with('success', 'Proyek berhasil dihapus dari wilayah');
    }

    public function destroy($picSubBidang)
    {
        // Decode base64 untuk mendapatkan nama asli
        $originalName = base64_decode($picSubBidang);

        // Ambil semua proyek dengan pic_sub_bidang ini
        $projects = Project::whereJsonContains('details->pic_sub_bidang', $originalName)->get();

        if ($projects->isEmpty()) {
            return redirect()->route('regions.index')->with('error', 'Wilayah tidak ditemukan');
        }

        // Hitung jumlah proyek
        $count = $projects->count();

        // Hapus semua proyek
        $projects->each->delete();

        return redirect()->route('regions.index')->with('success', "$count proyek berhasil dihapus dari wilayah");
    }
}
