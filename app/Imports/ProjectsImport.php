<?php

namespace App\Imports;

use App\Models\Project;
use App\Models\User;
use App\Models\RegionMapping;
use App\Models\UnmappedRegionLog;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProjectsImport implements ToModel, WithHeadingRow
{
    // Strict schema enforcement
    // Keys must match WithHeadingRow slug formatter output (Str::slug converts spaces to underscores)
    private const ALLOWED_COLUMNS = [
        'idpa',
        'namaproduk',
        'alamat',
        'customername',
        'createddate',
        'createdon',
        'jenismutasi',
        'targetaktivasi',
        'statuspa',
        'namaptl',
        'picsubbidang',
        'disposisi_ptl',
        'konfirmasi_ptl',
        'kendala_pa',
        'aging',
        'target_rfs',
        'note_weekly_progress',
        'statusinstalasikorporat',
        'kendalaglobal',
        'tanggalprovisioning',
    ];

    private string $action;
    private array $errors = [];

    public function __construct(string $action = 'update')
    {
        $this->action = $action;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function model(array $row)
    {
        // Normalize row keys: lowercase, trim whitespace
        $normalizedRow = [];
        foreach ($row as $key => $value) {
            if (is_string($key)) {
                $normalizedRow[strtolower(trim($key))] = is_string($value) ? trim($value) : $value;
            } else {
                $normalizedRow[$key] = $value;
            }
        }
        $row = $normalizedRow;

        // 1. Identifier Field Strategy: Reject row if exceeds limit (DO NOT truncate project_number)
        $idpaRaw = isset($row['idpa']) && !empty($row['idpa']) && $row['idpa'] !== '----' ? trim($row['idpa']) : null;
        if ($idpaRaw && strlen($idpaRaw) > 50) {
            $this->errors[] = "Baris dilewati: IDPA '{$idpaRaw}' melebihi batas 50 karakter (Integritas Pengenal Wajib Terjaga).";
            Log::warning("IMPORT SKIP: IDPA '{$idpaRaw}' exceeded 50 chars.");
            return null; // SKIP ROW
        }
        $projectNumber = $idpaRaw;

        // 2. Region identifier validation: Reject row if region code mapping input is too long
        $picSubBidangRaw = $row['picsubbidang'] ?? null;
        if (!empty($picSubBidangRaw)) {
            if (strlen(trim($picSubBidangRaw)) > 150) {
                $this->errors[] = "Baris dilewati: Wilayah / PIC Sub Bidang '{$picSubBidangRaw}' untuk IDPA '{$projectNumber}' melebihi batas 150 karakter.";
                Log::warning("IMPORT SKIP: PIC Sub Bidang exceeded 150 chars for IDPA '{$projectNumber}'.");
                return null; // SKIP ROW
            }
        }

        // 3. Descriptive Fields Strategy: Safe truncation with warning log
        $customerName = $row['customername'] ?? $row['customer_name'] ?? null;
        if (!$customerName || $customerName === '----') {
            $customerName = null;
        } else {
            $customerName = trim($customerName);
            if (strlen($customerName) > 150) {
                $customerNameTruncated = substr($customerName, 0, 150);
                $this->errors[] = "Pemberitahuan: Nama Customer untuk IDPA '{$projectNumber}' disesuaikan (melebihi 150 karakter).";
                $customerName = $customerNameTruncated;
            }
        }

        $productName = $row['namaproduk'] ?? null;
        if ($productName) {
            $productName = trim($productName);
            if (strlen($productName) > 100) {
                $productNameTruncated = substr($productName, 0, 100);
                $this->errors[] = "Pemberitahuan: Nama Produk untuk IDPA '{$projectNumber}' disesuaikan (melebihi 100 karakter).";
                $productName = $productNameTruncated;
            }
        }

        $address = $row['alamat'] ?? null;
        $createdDate = $this->parseDate($row['createddate'] ?? null);
        $createdOn = $this->parseDateTime($row['createdon'] ?? null);

        $mutationType = $row['jenismutasi'] ?? null;
        if ($mutationType) {
            $mutationType = trim($mutationType);
            if (strlen($mutationType) > 50) {
                $mutationTypeTruncated = substr($mutationType, 0, 50);
                $this->errors[] = "Pemberitahuan: Jenis Mutasi untuk IDPA '{$projectNumber}' disesuaikan (melebihi 50 karakter).";
                $mutationType = $mutationTypeTruncated;
            }
        }

        $targetActivation = $this->parseDate($row['targetaktivasi'] ?? null);

        $paStatus = $row['statuspa'] ?? null;
        if ($paStatus) {
            $paStatus = trim($paStatus);
            if (strlen($paStatus) > 50) {
                $paStatusTruncated = substr($paStatus, 0, 50);
                $this->errors[] = "Pemberitahuan: Status PA untuk IDPA '{$projectNumber}' disesuaikan (melebihi 50 karakter).";
                $paStatus = $paStatusTruncated;
            }
        }
        
        $ptlNameRaw = $row['namaptl'] ?? null;
        if ($ptlNameRaw) {
            $ptlNameRaw = trim($ptlNameRaw);
            if (strlen($ptlNameRaw) > 100) {
                $ptlNameTruncated = substr($ptlNameRaw, 0, 100);
                $this->errors[] = "Pemberitahuan: Nama PTL '{$ptlNameRaw}' disesuaikan (melebihi 100 karakter).";
                $ptlNameRaw = $ptlNameTruncated;
            }
        }
        
        $ptlDisposition = $row['disposisi_ptl'] ?? null;

        $ptlConfirmation = $row['konfirmasi_ptl'] ?? null;
        if ($ptlConfirmation) {
            $ptlConfirmation = trim($ptlConfirmation);
            if (strlen($ptlConfirmation) > 100) {
                $ptlConfirmationTruncated = substr($ptlConfirmation, 0, 100);
                $this->errors[] = "Pemberitahuan: Konfirmasi PTL untuk IDPA '{$projectNumber}' disesuaikan (melebihi 100 karakter).";
                $ptlConfirmation = $ptlConfirmationTruncated;
            }
        }
        $paConstraint = $row['kendala_pa'] ?? null;
        $targetRfs = $this->parseDate($row['target_rfs'] ?? null);
        $noteWeeklyProgress = $row['note_weekly_progress'] ?? null;
        
        // New columns for status logic
        $installationStatus = $row['statusinstalasikorporat'] ?? null;
        $globalConstraint = $row['kendalaglobal'] ?? null;
        $provisioningDate = $this->parseDate($row['tanggalprovisioning'] ?? null);

        // Skip rows without IDPA or customer name
        if (!$projectNumber && !$customerName) {
            Log::info('IMPORT SKIP: missing IDPA and customer name', ['row' => $row]);
            return null;
        }
        if (!$projectNumber) {
            Log::info('IMPORT SKIP: missing IDPA', ['row' => $row]);
            return null;
        }
        if (!$customerName) {
            Log::info('IMPORT SKIP: missing customer name for IDPA: ' . $projectNumber);
            return null;
        }

        // STRICT ANTI-CORRUPTION LAYER (Upgraded to Ultimate Auto-Provisioning)
        // 1. Resolve Region Mapping First (Strict Partial Rejection)
        $regionId = null;
        if (!empty($picSubBidangRaw)) {
            $mapping = RegionMapping::whereRaw('LOWER(TRIM(pic_sub_bidang_value)) = LOWER(TRIM(?))', [$picSubBidangRaw])->first();
            if ($mapping && $mapping->region_id) {
                $regionId = $mapping->region_id;
            } else {
                // Check if the string matches an existing Region natively
                $region = \App\Models\Region::whereRaw('LOWER(TRIM(name)) = LOWER(TRIM(?))', [$picSubBidangRaw])->first();
                if ($region) {
                    // Auto-provision RegionMapping only for valid existing Regions
                    RegionMapping::create([
                        'pic_sub_bidang_value' => trim($picSubBidangRaw),
                        'region_id' => $region->id,
                    ]);
                    $regionId = $region->id;
                    Log::info('AUTO-MAPPED EXISTING REGION: ' . $picSubBidangRaw . ' -> ' . $region->name);
                } else {
                    Log::warning('REJECTED UNMAPPED REGION TYPO: ' . $picSubBidangRaw);
                    
                    // Record to UnmappedRegionLog
                    $log = \App\Models\UnmappedRegionLog::where('raw_string', trim($picSubBidangRaw))->first();
                    if ($log) {
                        $log->increment('attempt_count');
                        $log->update(['last_seen_at' => now()]);
                    } else {
                        \App\Models\UnmappedRegionLog::create([
                            'raw_string' => trim($picSubBidangRaw),
                            'attempt_count' => 1,
                            'last_seen_at' => now(),
                        ]);
                    }
                    
                    $this->errors[] = "Peringatan: Proyek IDPA '{$projectNumber}' dilewati karena wilayah '{$picSubBidangRaw}' tidak terdaftar di sistem. Silakan petakan wilayah ini di Kamus Pemetaan Wilayah.";
                    return null; // SKIP ROW
                }
            }
        } else {
            // Missing region entirely should also be rejected to maintain Geofencing integrity
            Log::warning('REJECTED MISSING REGION FOR IDPA: ' . $projectNumber);
            return null; // SKIP ROW
        }

        // 2. Resolve PTL via Exact Match or Auto-Create (Pure SQL Sanitization)
        $ptlId = null;
        if (!empty($ptlNameRaw)) {
            $user = User::whereRaw('LOWER(TRIM(name)) = LOWER(TRIM(?))', [$ptlNameRaw])->first();
            if (!$user) {
                // Auto-create PTL User
                $user = User::create([
                    'name' => trim($ptlNameRaw),
                    'email' => strtolower(str_replace(' ', '.', trim($ptlNameRaw))) . rand(10,99) . '@iconpln.co.id',
                    'password' => \Illuminate\Support\Facades\Hash::make(trim($ptlNameRaw)),
                    'role' => 'PTL',
                    'region_id' => $regionId,
                ]);
                Log::info('AUTO-CREATED PTL: ' . $ptlNameRaw);
            }
            $ptlId = $user->id;
        }

        // Map status using multi-column logic
        $status = $this->mapStatus($installationStatus, $paStatus, $provisioningDate, $globalConstraint, $paConstraint);

        // Check if project exists
        $existingProject = Project::where('project_number', $projectNumber)->first();

        if ($existingProject) {
            // If action is 'skip', don't update existing records
            if ($this->action === 'skip') {
                Log::info('IMPORT SKIP (duplicate): ' . $projectNumber);
                return null;
            }

            $existingProject->update([
                'customer_name' => $customerName,
                'product_name' => $productName,
                'address' => $address,
                'created_date' => $createdDate,
                'created_on' => $createdOn,
                'mutation_type' => $mutationType,
                'target_activation' => $targetActivation,
                'pa_status' => $paStatus,
                'ptl_id' => $ptlId,
                'region_id' => $regionId,
                'ptl_disposition' => $ptlDisposition,
                'ptl_confirmation' => $ptlConfirmation,
                'pa_constraint' => $paConstraint,
                'target_rfs' => $targetRfs,
                'notes' => $noteWeeklyProgress,
                'status' => $status,
            ]);
            Log::info('Updated project: ' . $projectNumber);
            return null;
        }

        // Create new project
        return new Project([
            'project_number' => $projectNumber,
            'customer_name' => $customerName,
            'product_name' => $productName,
            'address' => $address,
            'created_date' => $createdDate,
            'created_on' => $createdOn,
            'mutation_type' => $mutationType,
            'target_activation' => $targetActivation,
            'pa_status' => $paStatus,
            'ptl_id' => $ptlId,
            'region_id' => $regionId,
            'ptl_disposition' => $ptlDisposition,
            'ptl_confirmation' => $ptlConfirmation,
            'pa_constraint' => $paConstraint,
            'target_rfs' => $targetRfs,
            'notes' => $noteWeeklyProgress,
            'status' => $status,
            'target_date' => $targetRfs ?? $targetActivation ?? date('Y-m-d'),
            'created_by' => auth()->id() ?? 1,
        ]);
    }

    private function parseDate($value)
    {
        if (empty($value) || $value === '--/--/--' || $value === '----') {
            return null;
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

    private function parseDateTime($value)
    {
        if (empty($value) || $value === '--/--/--' || $value === '----') {
            return null;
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


    private function mapStatus($installationStatus, $paStatus, $provisioningDate, $globalConstraint, $paConstraint)
    {
        $installationStatus = strtoupper(trim($installationStatus ?? ''));
        $paStatus = strtoupper(trim($paStatus ?? ''));
        $globalConstraint = trim($globalConstraint ?? '');
        $paConstraint = trim($paConstraint ?? '');

        // 1. Logika SELESAI
        // statusInstalasiKorporat = DONE AND statusPA = READY TO BILL AND tanggalProvisioning terisi
        if ($installationStatus === 'DONE' && $paStatus === 'READY TO BILL' && !empty($provisioningDate)) {
            return 'Selesai';
        }

        // 2. Logika TERKENDALA
        // kendala_pa ≠ '00 Tidak Ada Kendala' OR Kendala Global ≠ '00-Tidak ada Kendala'
        // AND statusInstalasiKorporat bukan DONE dan bukan CANCEL
        $hasConstraint = ($paConstraint !== '' && $paConstraint !== '00 Tidak Ada Kendala') ||
                        ($globalConstraint !== '' && $globalConstraint !== '00-Tidak ada Kendala');

        if ($hasConstraint && $installationStatus !== 'DONE' && $installationStatus !== 'CANCEL') {
            return 'Terkendala';
        }

        // 3. Default
        return 'On Progress';
    }
}
