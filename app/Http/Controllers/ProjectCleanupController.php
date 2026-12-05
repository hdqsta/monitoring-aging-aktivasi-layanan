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

        // Retrieve and backup selected projects
        $backupFilename = null;
        if (request()->input('backup') !== '0') {
            $projects = Project::whereIn('id', $projectIds)->get();
            $backupFilename = \App\Services\ProjectBackupService::backupProjects($projects, 'cleanup_selected');
        }

        // Catat nomor proyek sebelum dihapus: whereIn()->delete() tidak memicu ProjectObserver
        $deletedNumbers = Project::whereIn('id', $projectIds)->pluck('project_number');

        $deletedCount = Project::whereIn('id', $projectIds)->delete();

        \App\Services\Activity::log(
            "Cleanup wilayah {$region->name}: hapus {$deletedCount} proyek: "
                . $deletedNumbers->take(10)->implode(', ')
                . ($deletedNumbers->count() > 10 ? '...' : '')
                . ($backupFilename ? " (backup: {$backupFilename})" : ' (tanpa backup)'),
            'projects',
            ['project_numbers' => $deletedNumbers->all(), 'backup' => $backupFilename]
        );

        $msg = 'Proyek berhasil dihapus dari wilayah.';
        if ($backupFilename) {
            $msg .= " Backup otomatis disimpan dan diunduh.";
        }

        $redirect = redirect()->route('project-cleanup.index')->with('success', $msg);
        if ($backupFilename) {
            $redirect = $redirect->with('download_backup', $backupFilename);
        }
        return $redirect;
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

        // Trigger backup before deletion
        $backupFilename = null;
        if (request()->input('backup') !== '0') {
            $backupFilename = \App\Services\ProjectBackupService::backupProjects($projects, 'cleanup_region');
        }

        // Hapus semua proyek
        $projects->each->delete();

        $msg = "$count proyek berhasil dihapus dari wilayah.";
        if ($backupFilename) {
            $msg .= " Backup otomatis disimpan dan diunduh.";
        }

        $redirect = redirect()->route('project-cleanup.index')->with('success', $msg);
        if ($backupFilename) {
            $redirect = $redirect->with('download_backup', $backupFilename);
        }
        return $redirect;
    }

    public function backupAll()
    {
        $projects = Project::all();
        if ($projects->isEmpty()) {
            return redirect()->route('project-cleanup.index')->with('error', 'Tidak ada proyek untuk dibackup');
        }

        $backupFilename = \App\Services\ProjectBackupService::backupProjects($projects, 'backup_all');

        return redirect()->route('project-cleanup.index')
            ->with('success', 'Backup seluruh proyek berhasil dibuat dan diunduh.')
            ->with('download_backup', $backupFilename);
    }

    public function backupRegion($picSubBidang)
    {
        $originalName = base64_decode($picSubBidang);
        $region = \App\Models\Region::where('name', $originalName)->first();

        if (!$region) {
            return redirect()->route('project-cleanup.index')->with('error', 'Wilayah tidak ditemukan');
        }

        $projects = Project::where('region_id', $region->id)->get();
        if ($projects->isEmpty()) {
            return redirect()->route('project-cleanup.index')->with('error', 'Tidak ada proyek di wilayah ini untuk dibackup');
        }

        $backupFilename = \App\Services\ProjectBackupService::backupProjects($projects, 'backup_region');

        return redirect()->route('project-cleanup.index')
            ->with('success', "Backup proyek wilayah {$originalName} berhasil dibuat dan diunduh.")
            ->with('download_backup', $backupFilename);
    }

    public function backupSelected(Request $request, $picSubBidang)
    {
        $originalName = base64_decode($picSubBidang);
        $region = \App\Models\Region::where('name', $originalName)->first();

        if (!$region) {
            return redirect()->route('project-cleanup.index')->with('error', 'Wilayah tidak ditemukan');
        }

        $projectIds = $request->input('project_ids', []);
        if (empty($projectIds)) {
            return redirect()->route('project-cleanup.index')->with('error', 'Pilih setidaknya satu proyek untuk dibackup');
        }

        $projects = Project::whereIn('id', $projectIds)->get();
        if ($projects->isEmpty()) {
            return redirect()->route('project-cleanup.index')->with('error', 'Proyek tidak ditemukan');
        }

        $backupFilename = \App\Services\ProjectBackupService::backupProjects($projects, 'backup_selected');

        return redirect()->route('project-cleanup.index')
            ->with('success', 'Backup proyek terpilih berhasil dibuat dan diunduh.')
            ->with('download_backup', $backupFilename);
    }
}

