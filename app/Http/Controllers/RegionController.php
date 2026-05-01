<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Project::whereNotNull('pic_sub_bidang')
            ->where('pic_sub_bidang', '!=', '')
            ->select('pic_sub_bidang', \DB::raw('count(*) as project_count'))
            ->groupBy('pic_sub_bidang')
            ->orderByRaw('LOWER(pic_sub_bidang)')
            ->get();

        return view('data-master.index', compact('regions'));
    }

    public function getProjects($picSubBidang)
    {
        $originalName = base64_decode($picSubBidang);

        $projects = Project::where('pic_sub_bidang', $originalName)
            ->select('id', 'project_number', 'customer_name')
            ->get();

        return response()->json($projects);
    }

    public function update(Request $request, $picSubBidang)
    {
        // Decode base64 untuk mendapatkan nama asli
        $originalName = base64_decode($picSubBidang);

        // Ambil proyek dengan pic_sub_bidang ini
        $projects = Project::where('pic_sub_bidang', $originalName)->get();

        if ($projects->isEmpty()) {
            return redirect()->route('data-master.index')->with('error', 'Wilayah tidak ditemukan');
        }

        // Ambil proyek yang dipilih untuk dihapus
        $projectIds = $request->input('project_ids', []);

        if (empty($projectIds)) {
            return redirect()->route('data-master.index')->with('error', 'Pilih setidaknya satu proyek untuk dihapus');
        }

        Project::whereIn('id', $projectIds)->delete();

        return redirect()->route('data-master.index')->with('success', 'Proyek berhasil dihapus dari wilayah');
    }

    public function destroy($picSubBidang)
    {
        // Decode base64 untuk mendapatkan nama asli
        $originalName = base64_decode($picSubBidang);

        // Ambil semua proyek dengan pic_sub_bidang ini
        $projects = Project::where('pic_sub_bidang', $originalName)->get();

        if ($projects->isEmpty()) {
            return redirect()->route('data-master.index')->with('error', 'Wilayah tidak ditemukan');
        }

        // Hitung jumlah proyek
        $count = $projects->count();

        // Hapus semua proyek
        $projects->each->delete();

        return redirect()->route('data-master.index')->with('success', "$count proyek berhasil dihapus dari wilayah");
    }
}
