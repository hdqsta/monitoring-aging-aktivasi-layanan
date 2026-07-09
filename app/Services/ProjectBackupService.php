<?php

namespace App\Services;

use App\Exports\ProjectsBackupExport;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ProjectBackupService
{
    /**
     * Backup a collection of projects to an Excel file in storage/app/backups.
     *
     * @param \Illuminate\Support\Collection $projects
     * @param string $sourceAction
     * @return string|null The filename of the created backup, or null if no projects to backup.
     */
    public static function backupProjects($projects, string $sourceAction = 'cleanup')
    {
        if ($projects->isEmpty()) {
            return null;
        }

        // Ensure backups directory exists
        if (!Storage::exists('backups')) {
            Storage::makeDirectory('backups');
        }

        $timestamp = now()->format('Y_m_d_His');
        $filename = "backup_projects_{$sourceAction}_{$timestamp}.xlsx";
        $filePath = "backups/{$filename}";

        Excel::store(new ProjectsBackupExport($projects), $filePath, 'local');

        // Log the activity to the system log
        \App\Services\Activity::log("Backup proyek dibuat: {$filename} untuk aksi {$sourceAction} (Jumlah: " . $projects->count() . " proyek)", 'projects');

        return $filename;
    }
}
