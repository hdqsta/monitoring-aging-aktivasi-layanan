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
        $filePath = $request->input('filePath');
        $limit = (int) $request->input('limit', 100);

        if (!$filePath) {
            $request->validate([
                'file' => 'required|file|mimes:xlsx,xls|max:10240',
            ], [
                'file.required' => 'Berkas Excel wajib diunggah.',
                'file.mimes' => 'Format berkas harus berupa .xlsx atau .xls.',
                'file.max' => 'Ukuran berkas tidak boleh melebihi 10MB.',
            ]);

            $file = $request->file('file');
            // Store file temporarily
            $filePath = $file->store('temp');
        }

        // Read first few rows for preview
        $previewData = Excel::toArray(new class($limit) implements ToCollection, WithHeadingRow {
            private int $limit;
            public function __construct(int $limit) {
                $this->limit = $limit;
            }
            public function collection(Collection $rows)
            {
                return $rows->take($this->limit)->toArray();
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
        // Tambahkan status hasil kalkulasi sebagai kolom virtual
        $displayHeaders['status'] = 'Status Pekerjaan';

        // Find existing projects for these preview rows
        $previewIdpas = [];
        foreach ($previewRows as $row) {
            $idpa = $row['idpa'] ?? null;
            if ($idpa) {
                $previewIdpas[] = $idpa;
            }
        }

        $existingProjects = [];
        if (!empty($previewIdpas)) {
            $existingProjects = Project::whereIn('project_number', $previewIdpas)
                ->with(['ptl', 'region'])
                ->get()
                ->keyBy('project_number');
        }

        foreach ($previewRows as &$row) {
            $idpa = $row['idpa'] ?? null;
            $existing = $idpa ? ($existingProjects[$idpa] ?? null) : null;
            $row['is_duplicate'] = (bool)$existing;
            $row['changed_fields'] = [];

            // Calculate virtual status field
            $installationStatus = $row['statusinstalasikorporat'] ?? null;
            $paStatus = $row['statuspa'] ?? null;
            
            // Resolve createdDate and createdYear for date parsing fallback
            $excelDate = $this->parseDate($row['createddate'] ?? null);
            $createdYear = null;
            if ($excelDate) {
                try {
                    $createdYear = \Carbon\Carbon::parse($excelDate)->year;
                } catch (\Exception $e) {}
            }
            
            $provisioningDate = $this->parseDate($row['tanggalprovisioning'] ?? null, $createdYear);
            $globalConstraint = $row['kendala_global'] ?? $row['kendalaglobal'] ?? null;
            $paConstraint = $row['kendala_pa'] ?? null;

            $calculatedStatus = $this->mapStatus($installationStatus, $paStatus, $provisioningDate, $globalConstraint, $paConstraint);
            $row['status'] = $calculatedStatus;

            if ($existing) {
                // Compare field by field
                // 1. namaproduk -> product_name
                if (isset($row['namaproduk']) && $this->isDifferent($row['namaproduk'], $existing->product_name)) {
                    $row['changed_fields']['namaproduk'] = $existing->product_name;
                }
                // 2. alamat -> address
                if (isset($row['alamat']) && $this->isDifferent($row['alamat'], $existing->address)) {
                    $row['changed_fields']['alamat'] = $existing->address;
                }
                // 3. customername -> customer_name
                if (isset($row['customername']) && $this->isDifferent($row['customername'], $existing->customer_name)) {
                    $row['changed_fields']['customername'] = $existing->customer_name;
                }
                // 4. createddate -> created_date
                $dbDate = $existing->created_date ? $existing->created_date->format('Y-m-d') : null;
                if ($excelDate && $excelDate !== $dbDate) {
                    $row['changed_fields']['createddate'] = $dbDate;
                }
                // 5. createdon -> created_on
                $excelDateTime = $this->parseDateTime($row['createdon'] ?? null, $createdYear);
                $dbDateTime = $existing->created_on ? $existing->created_on->format('Y-m-d H:i:s') : null;
                if ($excelDateTime && substr($excelDateTime, 0, 10) !== substr($dbDateTime, 0, 10)) {
                    $row['changed_fields']['createdon'] = $dbDateTime;
                }
                // 6. jenismutasi -> mutation_type
                if (isset($row['jenismutasi']) && $this->isDifferent($row['jenismutasi'], $existing->mutation_type)) {
                    $row['changed_fields']['jenismutasi'] = $existing->mutation_type;
                }
                // 7. targetaktivasi -> target_activation
                $excelAct = $this->parseDate($row['targetaktivasi'] ?? null, $createdYear);
                $dbAct = $existing->target_activation ? $existing->target_activation->format('Y-m-d') : null;
                if ($excelAct && $excelAct !== $dbAct) {
                    $row['changed_fields']['targetaktivasi'] = $dbAct;
                }
                // 8. statuspa -> pa_status
                if (isset($row['statuspa']) && $this->isDifferent($row['statuspa'], $existing->pa_status)) {
                    $row['changed_fields']['statuspa'] = $existing->pa_status;
                }
                
                // 9. Resolved PTL ID comparison to avoid false name formatting differences
                $excelPtlId = null;
                $ptlNameRaw = $row['namaptl'] ?? null;
                $ptlDisposition = $row['disposisi_ptl'] ?? null;
                $ptlNameForResolve = !empty($ptlNameRaw) ? $ptlNameRaw : (!empty($ptlDisposition) ? $ptlDisposition : null);
                if (!empty($ptlNameForResolve)) {
                    $user = \App\Models\User::whereRaw('LOWER(TRIM(name)) = LOWER(TRIM(?))', [$ptlNameForResolve])->first();
                    if ($user) {
                        $excelPtlId = $user->id;
                    }
                }
                if ($excelPtlId !== null && $excelPtlId !== $existing->ptl_id) {
                    $row['changed_fields']['namaptl'] = $existing->ptl ? $existing->ptl->name : '';
                }

                // 10. Resolved Region ID comparison to avoid false name mapping differences
                $excelRegionId = null;
                $picSubBidangRaw = $row['picsubbidang'] ?? null;
                if (!empty($picSubBidangRaw)) {
                    $mapping = \App\Models\RegionMapping::whereRaw('LOWER(TRIM(pic_sub_bidang_value)) = LOWER(TRIM(?))', [$picSubBidangRaw])->first();
                    if ($mapping && $mapping->region_id) {
                        $excelRegionId = $mapping->region_id;
                    } else {
                        $region = \App\Models\Region::whereRaw('LOWER(TRIM(name)) = LOWER(TRIM(?))', [$picSubBidangRaw])->first();
                        if ($region) {
                            $excelRegionId = $region->id;
                        }
                    }
                }
                if ($excelRegionId !== null && $excelRegionId !== $existing->region_id) {
                    $row['changed_fields']['picsubbidang'] = $existing->region ? $existing->region->name : '';
                }

                // 11. disposisi_ptl -> ptl_disposition
                if (isset($row['disposisi_ptl']) && $this->isDifferent($row['disposisi_ptl'], $existing->ptl_disposition)) {
                    $row['changed_fields']['disposisi_ptl'] = $existing->ptl_disposition;
                }
                // 12. konfirmasi_ptl -> ptl_confirmation
                if (isset($row['konfirmasi_ptl']) && $this->isDifferent($row['konfirmasi_ptl'], $existing->ptl_confirmation)) {
                    $row['changed_fields']['konfirmasi_ptl'] = $existing->ptl_confirmation;
                }
                // 13. kendala_pa -> pa_constraint
                if (isset($row['kendala_pa']) && $this->isDifferent($row['kendala_pa'], $existing->pa_constraint)) {
                    $row['changed_fields']['kendala_pa'] = $existing->pa_constraint;
                }
                // 15. target_rfs -> target_rfs
                $excelRfs = $this->parseDate($row['target_rfs'] ?? null, $createdYear);
                $dbRfs = $existing->target_rfs ? $existing->target_rfs->format('Y-m-d') : null;
                if ($excelRfs && $excelRfs !== $dbRfs) {
                    $row['changed_fields']['target_rfs'] = $dbRfs;
                }
                // 16. note_weekly_progress -> notes
                if (isset($row['note_weekly_progress']) && $this->isDifferent($row['note_weekly_progress'], $existing->notes)) {
                    $row['changed_fields']['note_weekly_progress'] = $existing->notes;
                }
                // 17. calculated status -> status
                if ($this->isDifferent($calculatedStatus, $existing->status)) {
                    $row['changed_fields']['status'] = $existing->status;
                }
            }
        }
        unset($row);

        // Filter previewRows: only keep new rows or duplicates with changes
        $filteredRows = [];
        $existingCount = 0;
        foreach ($previewRows as $row) {
            if (!$row['is_duplicate']) {
                $filteredRows[] = $row;
            } else {
                if (!empty($row['changed_fields'])) {
                    $filteredRows[] = $row;
                    $existingCount++;
                }
            }
        }
        $previewRows = $filteredRows;

        return view('import.preview', compact('previewRows', 'displayHeaders', 'existingCount', 'filePath', 'allHeaders', 'limit'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'filePath' => 'required',
            'action' => 'required|in:update,skip',
            'decisions' => 'nullable|array',
        ]);

        $filePath = $request->filePath;
        $action = $request->action;
        $decisions = $request->input('decisions', []);

        try {
            $import = new ProjectsImport($action, $decisions);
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

    private function parseWeekMonthFormat($value, $fallbackYear = null)
    {
        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);

        if (preg_match('/^w(\d+)\s+([a-zA-Z]+)/i', $value, $matches)) {
            $week = (int) $matches[1];
            $monthName = strtolower(trim($matches[2]));

            $monthsMap = [
                'januari' => 1, 'january' => 1, 'jan' => 1,
                'februari' => 2, 'february' => 2, 'feb' => 2,
                'maret' => 3, 'march' => 3, 'mar' => 3,
                'april' => 4, 'apr' => 4,
                'mei' => 5, 'may' => 5,
                'juni' => 6, 'june' => 6, 'jun' => 6,
                'juli' => 7, 'july' => 7, 'jul' => 7,
                'agustus' => 8, 'august' => 8, 'agu' => 8, 'aug' => 8,
                'september' => 9, 'sept' => 9, 'sep' => 9,
                'oktober' => 10, 'october' => 10, 'okt' => 10, 'oct' => 10,
                'november' => 11, 'nov' => 11,
                'desember' => 12, 'december' => 12, 'des' => 12, 'dec' => 12
            ];

            $month = $monthsMap[$monthName] ?? null;
            if ($month) {
                $year = $fallbackYear ?? now()->year; 

                $day = 7;
                if ($week === 2) $day = 14;
                elseif ($week === 3) $day = 21;
                elseif ($week >= 4) $day = 28;

                return sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        return null;
    }

    private function parseDate($value, $fallbackYear = null)
    {
        if (empty($value) || $value === '--/--/--' || $value === '----') {
            return null;
        }

        $parsedWeekMonth = $this->parseWeekMonthFormat($value, $fallbackYear);
        if ($parsedWeekMonth) {
            return $parsedWeekMonth;
        }

        try {
            if (is_numeric($value)) {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('Y-m-d');
            } elseif (is_string($value)) {
                return \Carbon\Carbon::parse($value)->format('Y-m-d');
            }
        } catch (\Exception $e) {
            Log::warning('Could not parse date: ' . $value . ' - ' . $e->getMessage());
        }

        return null;
    }

    private function parseDateTime($value, $fallbackYear = null)
    {
        if (empty($value) || $value === '--/--/--' || $value === '----') {
            return null;
        }

        $parsedWeekMonth = $this->parseWeekMonthFormat($value, $fallbackYear);
        if ($parsedWeekMonth) {
            return $parsedWeekMonth . ' 00:00:00';
        }

        try {
            if (is_numeric($value)) {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('Y-m-d H:i:s');
            } elseif (is_string($value)) {
                return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
            }
        } catch (\Exception $e) {
            Log::warning('Could not parse datetime: ' . $value . ' - ' . $e->getMessage());
        }

        return null;
    }

    private function isDifferent($excelVal, $dbVal)
    {
        $excelVal = strtolower(trim((string)($excelVal ?? '')));
        $dbVal = strtolower(trim((string)($dbVal ?? '')));

        if ($excelVal === '-' || $excelVal === 'null') {
            $excelVal = '';
        }
        if ($dbVal === '-' || $dbVal === 'null') {
            $dbVal = '';
        }

        return $excelVal !== $dbVal;
    }

    private function mapStatus($installationStatus, $paStatus, $provisioningDate, $globalConstraint, $paConstraint)
    {
        $installationStatus = strtoupper(trim($installationStatus ?? ''));
        $paStatus = strtoupper(trim($paStatus ?? ''));
        $globalConstraint = trim($globalConstraint ?? '');
        $paConstraint = trim($paConstraint ?? '');

        // 1. Logika SELESAI
        if (in_array($installationStatus, ['DONE', 'BAI']) && $paStatus === 'READY TO BILL' && !empty($provisioningDate)) {
            return 'Selesai';
        }

        // 2. Logika TERKENDALA
        $hasConstraint = ($paConstraint !== '' && $paConstraint !== '00 Tidak Ada Kendala') ||
                        ($globalConstraint !== '' && $globalConstraint !== '00-Tidak ada Kendala');

        if ($hasConstraint && !in_array($installationStatus, ['DONE', 'BAI', 'CANCEL'])) {
            return 'Terkendala';
        }

        // 3. Default
        return 'On Progress';
    }
}
