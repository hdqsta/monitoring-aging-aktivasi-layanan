<?php

namespace App\Imports;

use App\Models\Project;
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

    public function __construct(string $action = 'update')
    {
        $this->action = $action;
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

        // Strict extraction - only allowed columns (keys use underscores from slug formatter)
        $projectNumber = isset($row['idpa']) && !empty($row['idpa']) && $row['idpa'] !== '----' ? $row['idpa'] : null;
        $customerName = $row['customername'] ?? $row['customer_name'] ?? null;
        if (!$customerName || $customerName === '----') {
            $customerName = null;
        }
        $productName = $row['namaproduk'] ?? null;
        $address = $row['alamat'] ?? null;
        $createdDate = $this->parseDate($row['createddate'] ?? null);
        $createdOn = $this->parseDateTime($row['createdon'] ?? null);
        $mutationType = $row['jenismutasi'] ?? null;
        $targetActivation = $this->parseDate($row['targetaktivasi'] ?? null);
        $paStatus = $row['statuspa'] ?? null;
        $ptlName = $row['namaptl'] ?? null;
        $picSubBidang = $row['picsubbidang'] ?? null;
        $ptlDisposition = $row['disposisi_ptl'] ?? null;
        $ptlConfirmation = $row['konfirmasi_ptl'] ?? null;
        $paConstraint = $row['kendala_pa'] ?? null;
        $aging = $this->parseAging($row['aging'] ?? null);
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
                'ptl_name' => $ptlName,
                'pic_sub_bidang' => $picSubBidang,
                'ptl_disposition' => $ptlDisposition,
                'ptl_confirmation' => $ptlConfirmation,
                'pa_constraint' => $paConstraint,
                'aging' => $aging,
                'target_rfs' => $targetRfs,
                'notes' => $noteWeeklyProgress,
                'status' => $status,
                'provisioning_date' => $provisioningDate,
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
            'ptl_name' => $ptlName,
            'pic_sub_bidang' => $picSubBidang,
            'ptl_disposition' => $ptlDisposition,
            'ptl_confirmation' => $ptlConfirmation,
            'pa_constraint' => $paConstraint,
            'aging' => $aging,
            'target_rfs' => $targetRfs,
            'notes' => $noteWeeklyProgress,
            'status' => $status,
            'provisioning_date' => $provisioningDate,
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

    private function parseAging($value)
    {
        if (empty($value) || !is_numeric($value)) {
            return null;
        }
        return (int) $value;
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
