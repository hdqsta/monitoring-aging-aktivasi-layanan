<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Imports\ProjectsImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;

class ImportController extends Controller
{
    // Kolom strict schema enforcement
    // Keys must match WithHeadingRow slug formatter output (Str::slug converts spaces to underscores)
    private array $previewColumns = [
        'idpa' => 'IDPA',
        'namaproduk' => 'Nama Produk',
        'alamat' => 'Alamat',
        'customername' => 'Customer Name',
        'createddate' => 'Created Date',
        'createdon' => 'Created On',
        'jenismutasi' => 'Jenis Mutasi',
        'targetaktivasi' => 'Target Aktivasi',
        'statuspa' => 'Status PA',
        'namaptl' => 'Nama PTL',
        'picsubbidang' => 'PIC Sub Bidang',
        'disposisi_ptl' => 'Disposisi PTL',
        'konfirmasi_ptl' => 'Konfirmasi PTL',
        'kendala_pa' => 'Kendala PA',
        'aging' => 'Aging',
        'target_rfs' => 'Target RFS',
        'note_weekly_progress' => 'Note Weekly Progress',
    ];

    public function index()
    {
        return view('import.index');
    }

    public function previewGet()
    {
        return redirect()->route('import.index');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:10240',
        ]);

        $file = $request->file('file');

        // Store file temporarily
        $filePath = $file->store('temp');

        // Read first few rows for preview
        $previewData = Excel::toArray(new class implements ToCollection, WithHeadingRow {
            public function collection(Collection $rows)
            {
                return $rows->take(10)->toArray();
            }
        }, $filePath);

        $previewRows = $previewData[0] ?? [];
        $allHeaders = !empty($previewRows) ? array_keys($previewRows[0] ?? []) : [];

        // Normalize headers: lowercase, trim
        $allHeaders = array_map(fn($h) => strtolower(trim($h)), $allHeaders);

        // Validate required columns exist
        $requiredColumns = array_keys($this->previewColumns);
        $missingColumns = [];
        foreach ($requiredColumns as $col) {
            // Handle columns that WithHeadingRow converts (spaces become spaces after strtolower)
            $searchKey = strtolower($col);
            if (!in_array($searchKey, $allHeaders)) {
                $missingColumns[] = $col;
            }
        }

        if (!empty($missingColumns)) {
            // Delete temp file
            if (file_exists(storage_path('app/private/' . $filePath))) {
                unlink(storage_path('app/private/' . $filePath));
            }
            return back()->with('error', 'Kolom tidak ditemukan: ' . implode(', ', $missingColumns) . '. Pastikan header Excel cocok dengan schema (17 kolom strict).');
        }

        // Filter headers yang akan ditampilkan
        $displayHeaders = [];
        foreach ($this->previewColumns as $key => $label) {
            $searchKey = strtolower($key);
            if (in_array($searchKey, $allHeaders)) {
                $displayHeaders[$searchKey] = $label;
            }
        }

        // Check for duplicates - IDPA
        $allData = Excel::toArray(new class implements ToCollection, WithHeadingRow {
            public function collection(Collection $rows)
            {
                return $rows->toArray();
            }
        }, $filePath);

        $idpaList = [];
        foreach ($allData[0] ?? [] as $row) {
            $idpa = $row['idpa'] ?? null;
            if ($idpa) {
                $idpaList[] = $idpa;
            }
        }

        $idpaList = array_filter($idpaList);
        $existingCount = 0;
        if (!empty($idpaList)) {
            $existingCount = Project::whereIn('project_number', $idpaList)->count();
        }

        return view('import.preview', compact('previewRows', 'displayHeaders', 'existingCount', 'filePath', 'allHeaders'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'filePath' => 'required',
            'action' => 'required|in:update,skip',
        ]);

        $filePath = $request->filePath;
        $action = $request->action;

        try {
            $import = new ProjectsImport($action);
            Excel::import($import, $filePath);

            // Delete temp file
            if (file_exists(storage_path('app/private/' . $filePath))) {
                unlink(storage_path('app/private/' . $filePath));
            }

            $warnings = $import->getErrors();

            if (!empty($warnings)) {
                return redirect()->route('projects.index')
                    ->with('success', 'Import data selesai!')
                    ->with('warnings', $warnings);
            }

            return redirect()->route('projects.index')->with('success', 'Import data berhasil!');
        } catch (\Exception $e) {
            Log::error('Import failed: ' . $e->getMessage());
            return back()->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }
}
