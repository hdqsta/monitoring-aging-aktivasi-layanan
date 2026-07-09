<?php

namespace App\Imports;

use App\Models\NoteWeekly;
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
        'note_weekly_kendala',
        'note_weekly_progress',
        'statusinstalasikorporat',
        'kendalaglobal',
        'tanggalprovisioning',
    ];

    private string $action;
    private array $decisions = [];
    private array $errors = [];

    public function __construct(string $action = 'update', array $decisions = [])
    {
        $this->action = $action;
        $this->decisions = $decisions;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    // =========================================================================
    // INGESTION & DATA TRANSFORMATION LAYER (ANTI-CORRUPTION LAYER)
    // Penjelasan Lengkap: cheatsheet_sidang.md -> Section 1 & Section 2
    // =========================================================================
    public function model(array $row)
    {
        // NORMALISASI KUNCI / HEADERS EXCEL:
        // CTRL + / : Melakukan penyeragaman format header kolom Excel (menghapus spasi, underscore, lower-case)
        // agar kolom seperti "ID PA", "id_pa", atau "Id Pa" terdeteksi sebagai key yang sama di array.
        $normalizedRow = [];
        foreach ($row as $key => $value) {
            if (is_string($key)) {
                $lowerKey = strtolower(trim($key));
                $val = is_string($value) ? trim($value) : $value;
                $normalizedRow[$lowerKey] = $val;
                
                $strippedKey = str_replace(['_', ' '], '', $lowerKey);
                $normalizedRow[$strippedKey] = $val;
            } else {
                $normalizedRow[$key] = $value;
            }
        }
        $row = $normalizedRow;

        // PROTEKSI VALIDASI PANJANG KARAKTER (SCHEMA ENFORCEMENT):
        // CTRL + / : IDPA wajib presisi (ID unik proyek) dan tidak boleh di-truncate. Jika > 30 karakter, SKIP baris data.
        $idpaRaw = isset($row['idpa']) && !empty($row['idpa']) && $row['idpa'] !== '----' ? trim($row['idpa']) : null;
        if ($idpaRaw && strlen($idpaRaw) > 30) {
            $this->errors[] = "Baris dilewati: IDPA '{$idpaRaw}' melebihi batas 30 karakter (Integritas Pengenal Wajib Terjaga).";
            Log::warning("IMPORT SKIP: IDPA '{$idpaRaw}' exceeded 30 chars.");
            return null; // SKIP ROW
        }
        $projectNumber = $idpaRaw;

        // CTRL + / : PIC Sub Bidang dibatasi maksimal 80 karakter. Jika lebih, SKIP baris data demi keamanan buffer.
        $picSubBidangRaw = $row['picsubbidang'] ?? null;
        if (!empty($picSubBidangRaw)) {
            if (strlen(trim($picSubBidangRaw)) > 80) {
                $this->errors[] = "Baris dilewati: Wilayah / PIC Sub Bidang '{$picSubBidangRaw}' untuk IDPA '{$projectNumber}' melebihi batas 80 karakter.";
                Log::warning("IMPORT SKIP: PIC Sub Bidang exceeded 80 chars for IDPA '{$projectNumber}'.");
                return null; // SKIP ROW
            }
        }

        // 3. Descriptive Fields Strategy: Safe truncation with warning log
        $customerName = $row['customername'] ?? $row['customer_name'] ?? null;
        if (!$customerName || $customerName === '----') {
            $customerName = null;
        } else {
            $customerName = trim($customerName);
            if (strlen($customerName) > 100) {
                $customerNameTruncated = substr($customerName, 0, 100);
                $this->errors[] = "Pemberitahuan: Nama Customer untuk IDPA '{$projectNumber}' disesuaikan (melebihi 100 karakter).";
                $customerName = $customerNameTruncated;
            }
        }

        $productName = $row['namaproduk'] ?? null;
        if ($productName) {
            $productName = trim($productName);
            if (strlen($productName) > 70) {
                $productNameTruncated = substr($productName, 0, 70);
                $this->errors[] = "Pemberitahuan: Nama Produk untuk IDPA '{$projectNumber}' disesuaikan (melebihi 70 karakter).";
                $productName = $productNameTruncated;
            }
        }

        $address = $row['alamat'] ?? null;
        $createdDate = $this->parseDate($row['createddate'] ?? null);
        
        // Ekstrak tahun pembuatan proyek secara dinamis untuk mengawal tahun RFS target
        $createdYear = null;
        if ($createdDate) {
            try {
                $createdYear = \Carbon\Carbon::parse($createdDate)->year;
            } catch (\Exception $e) {
                // ignore
            }
        }

        $createdOn = $this->parseDateTime($row['createdon'] ?? null, $createdYear);

        $mutationType = $row['jenismutasi'] ?? null;
        if ($mutationType) {
            $mutationType = trim($mutationType);
            if (strlen($mutationType) > 25) {
                $mutationTypeTruncated = substr($mutationType, 0, 25);
                $this->errors[] = "Pemberitahuan: Jenis Mutasi untuk IDPA '{$projectNumber}' disesuaikan (melebihi 25 karakter).";
                $mutationType = $mutationTypeTruncated;
            }
        }

        $targetActivation = $this->parseDate($row['targetaktivasi'] ?? null, $createdYear);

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
            if (strlen($ptlNameRaw) > 70) {
                $ptlNameTruncated = substr($ptlNameRaw, 0, 70);
                $this->errors[] = "Pemberitahuan: Nama PTL '{$ptlNameRaw}' disesuaikan (melebihi 70 karakter).";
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
        $targetRfs = $this->parseDate($row['target_rfs'] ?? null, $createdYear);
        $noteWeeklyKendala  = !empty($row['note_weekly_kendala'])  && $row['note_weekly_kendala']  !== '-' ? trim($row['note_weekly_kendala'])  : null;
        $noteWeeklyProgress = !empty($row['note_weekly_progress']) && $row['note_weekly_progress'] !== '-' ? trim($row['note_weekly_progress']) : null;
        
        // New columns for status logic
        $installationStatus = $row['statusinstalasikorporat'] ?? null;
        $globalConstraint = $row['kendala_global'] ?? $row['kendalaglobal'] ?? null;
        $provisioningDate = $this->parseDate($row['tanggalprovisioning'] ?? null, $createdYear);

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

        // RESOLVE PTL & AUTO-PROVISIONING USER ACCOUNT:
        // CTRL + / : Mencari user PTL dengan kecocokan nama (case-insensitive & trim).
        // Jika nama PTL di Excel belum terdaftar, sistem akan otomatis membuatkan akun PTL baru
        // dengan password default (enkripsi Hash nama PTL) dan region_id sesuai baris data tersebut.
        // Penjelasan Lengkap: cheatsheet_sidang.md -> Section 8 (Auto-Provisioning PTL)
        $ptlId = null;
        $ptlNameForResolve = !empty($ptlNameRaw) ? $ptlNameRaw : (!empty($ptlDisposition) ? $ptlDisposition : null);
        if (!empty($ptlNameForResolve)) {
            $user = User::whereRaw('LOWER(TRIM(name)) = LOWER(TRIM(?))', [$ptlNameForResolve])->first();
            if (!$user) {
                // Auto-create PTL User
                $user = User::create([
                    'name' => trim($ptlNameForResolve),
                    'email' => strtolower(str_replace(' ', '.', trim($ptlNameForResolve))) . rand(10,99) . '@iconpln.co.id',
                    'password' => \Illuminate\Support\Facades\Hash::make(trim($ptlNameForResolve)),
                    'role' => 'PTL',
                    'region_id' => $regionId,
                ]);
                Log::info('AUTO-CREATED PTL: ' . $ptlNameForResolve);
            }
            $ptlId = $user->id;
        }

        // VALIDASI INTEGRITAS KOMBINASI STATUS (STATUS STATE MACHINE VALIDATION):
        // CTRL + / : Memvalidasi kesesuaian antara Status PA dan Status Instalasi Korporat.
        // Aturan: 
        // - Jika Status PA = AKTIVASI, Status Instalasi harus OPEN, ON PROGRESS, atau BAI.
        // - Jika Status PA = READY TO BILL, Status Instalasi harus BAI atau DONE.
        // - Jika Status PA = PA CANCEL, Status Instalasi harus CANCEL.
        // Jika tidak sesuai, baris akan di-SKIP (dilewati) untuk melindungi integritas data RDBMS.
        // Penjelasan Lengkap: cheatsheet_sidang.md -> Section 1 (Aturan Validasi)
        $paStatusUpper = strtoupper(trim($paStatus ?? ''));
        $instStatusUpper = strtoupper(trim($installationStatus ?? ''));

        if (!empty($paStatusUpper) || !empty($instStatusUpper)) {
            $isValid = true;

            // Enforce rules for status combinations
            if ($paStatusUpper === 'AKTIVASI') {
                if (!in_array($instStatusUpper, ['OPEN', 'ON PROGRESS', 'BAI'])) {
                    $isValid = false;
                }
            } elseif ($paStatusUpper === 'READY TO BILL') {
                if (!in_array($instStatusUpper, ['BAI', 'DONE'])) {
                    $isValid = false;
                }
            } elseif ($paStatusUpper === 'PA CANCEL') {
                if ($instStatusUpper !== 'CANCEL') {
                    $isValid = false;
                }
            }

            if (!$isValid) {
                $this->errors[] = "Baris dilewati: IDPA '{$projectNumber}' memiliki kombinasi status tidak valid (Status PA: '{$paStatus}', Status Instalasi: '{$installationStatus}').";
                Log::warning("IMPORT SKIP: Invalid status combination (PA: '{$paStatusUpper}', Inst: '{$instStatusUpper}') for IDPA '{$projectNumber}'.");
                return null; // SKIP ROW
            }
        }
        

        // Map status using multi-column logic
        $status = $this->mapStatus($installationStatus, $paStatus, $provisioningDate, $globalConstraint, $paConstraint);

        // Check if project exists
        $existingProject = Project::where('project_number', $projectNumber)->first();

        if ($existingProject) {
            // Determine the specific action for this project
            $rowAction = $this->decisions[$projectNumber] ?? $this->action;

            // If action is 'skip', don't update existing records
            if ($rowAction === 'skip') {
                Log::info('IMPORT SKIP (duplicate): ' . $projectNumber);
                return null;
            }

            $existingProject->update([
                'customer_name'    => $customerName,
                'product_name'     => $productName,
                'address'          => $address,
                'created_date'     => $createdDate,
                'created_on'       => $createdOn,
                'mutation_type'    => $mutationType,
                'target_activation'=> $targetActivation,
                'pa_status'        => $paStatus,
                'ptl_id'           => $ptlId,
                'region_id'        => $regionId,
                'ptl_disposition'  => $ptlDisposition,
                'ptl_confirmation' => $ptlConfirmation,
                'pa_constraint'    => $paConstraint,
                'target_rfs'       => $targetRfs,
                'notes'            => $noteWeeklyProgress,
                'status'           => $status,
                'installation_status' => $installationStatus,
            ]);

            // Simpan note weekly ke table note_weeklies jika ada data baru/berbeda dari Excel
            if ($noteWeeklyKendala || $noteWeeklyProgress) {
                $newKendala = $noteWeeklyKendala ?? 'Tidak Ada Kendala';
                $newProgress = $noteWeeklyProgress ?? '-';

                $latestNote = $existingProject->noteWeeklies()->orderByDesc('created_at')->first();
                $shouldCreateNote = true;
                if ($latestNote) {
                    $isKendalaSame = strtolower(trim((string)$latestNote->kendala)) === strtolower(trim((string)$newKendala));
                    $isProgressSame = strtolower(trim((string)$latestNote->progress)) === strtolower(trim((string)$newProgress));
                    if ($isKendalaSame && $isProgressSame) {
                        $shouldCreateNote = false;
                    }
                }

                if ($shouldCreateNote) {
                    NoteWeekly::create([
                        'project_id' => $existingProject->id,
                        'user_id'    => auth()->id() ?? 1,
                        'kendala'    => $newKendala,
                        'progress'   => $newProgress,
                    ]);
                    Log::info('NoteWeekly created (update) for: ' . $projectNumber);
                }
            }

            Log::info('Updated project: ' . $projectNumber);
            return null;
        }

        // Create new project
        $newProject = Project::create([
            'project_number'   => $projectNumber,
            'customer_name'    => $customerName,
            'product_name'     => $productName,
            'address'          => $address,
            'created_date'     => $createdDate,
            'created_on'       => $createdOn,
            'mutation_type'    => $mutationType,
            'target_activation'=> $targetActivation,
            'pa_status'        => $paStatus,
            'ptl_id'           => $ptlId,
            'region_id'        => $regionId,
            'ptl_disposition'  => $ptlDisposition,
            'ptl_confirmation' => $ptlConfirmation,
            'pa_constraint'    => $paConstraint,
            'target_rfs'       => $targetRfs,
            'notes'            => $noteWeeklyProgress,
            'status'           => $status,
            'target_date'      => $targetRfs ?? $targetActivation ?? date('Y-m-d'),
            'created_by'       => auth()->id() ?? 1,
            'installation_status' => $installationStatus,
        ]);

        // Simpan note weekly ke table note_weeklies jika ada data dari Excel
        if ($noteWeeklyKendala || $noteWeeklyProgress) {
            NoteWeekly::create([
                'project_id' => $newProject->id,
                'user_id'    => auth()->id() ?? 1,
                'kendala'    => $noteWeeklyKendala  ?? 'Tidak Ada Kendala',
                'progress'   => $noteWeeklyProgress ?? '-',
            ]);
            Log::info('NoteWeekly created (new) for: ' . $projectNumber);
        }

        return null; // sudah di-create manual, tidak perlu return model
    }

    private function parseWeekMonthFormat($value, $fallbackYear = null)
    {
        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);

        // Regex untuk mendeteksi format "W1 September", "w4 oktober", dll.
        if (preg_match('/^w(\d+)\s+([a-zA-Z]+)/i', $value, $matches)) {
            $week = (int) $matches[1];
            $monthName = strtolower(trim($matches[2]));

            // Mapping nama bulan Indonesia & Inggris ke angka bulan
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
                // Tahun dinamis: Prioritaskan tahun pembuatan proyek, fallback ke tahun sistem saat ini (misal 2026/2027)
                $year = $fallbackYear ?? now()->year; 

                // Konversi Minggu ke Hari:
                // W1 -> Tanggal 7
                // W2 -> Tanggal 14
                // W3 -> Tanggal 21
                // W4+ -> Tanggal 28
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

        // Coba deteksi format khusus "W[X] Bulan" dengan membawa info tahun fallback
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

        // Coba deteksi format khusus "W[X] Bulan" dengan membawa info tahun fallback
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


    private function mapStatus($installationStatus, $paStatus, $provisioningDate, $globalConstraint, $paConstraint)
    {
        $installationStatus = strtoupper(trim($installationStatus ?? ''));
        $paStatus = strtoupper(trim($paStatus ?? ''));
        $globalConstraint = trim($globalConstraint ?? '');
        $paConstraint = trim($paConstraint ?? '');

        // 1. Logika SELESAI
        // statusInstalasiKorporat = DONE atau BAI AND statusPA = READY TO BILL AND tanggalProvisioning terisi
        if (in_array($installationStatus, ['DONE', 'BAI']) && $paStatus === 'READY TO BILL' && !empty($provisioningDate)) {
            return 'Selesai';
        }

        // 2. Logika TERKENDALA
        // kendala_pa ≠ '00 Tidak Ada Kendala' OR Kendala Global ≠ '00-Tidak ada Kendala'
        // AND statusInstalasiKorporat bukan DONE, BAI, dan CANCEL
        $hasConstraint = ($paConstraint !== '' && $paConstraint !== '00 Tidak Ada Kendala') ||
                        ($globalConstraint !== '' && $globalConstraint !== '00-Tidak ada Kendala');

        if ($hasConstraint && !in_array($installationStatus, ['DONE', 'BAI', 'CANCEL'])) {
            return 'Terkendala';
        }

        // 3. Default
        return 'On Progress';
    }
}
