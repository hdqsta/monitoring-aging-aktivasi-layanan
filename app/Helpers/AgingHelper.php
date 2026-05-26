<?php

namespace App\Helpers;

use App\Models\AgingSetting;

class AgingHelper
{
    /**
     * Ambil konfigurasi threshold aging dari database.
     *
     * Menggunakan firstOrCreate sehingga:
     * 1. Tidak pernah mengembalikan null (tidak ada NPE).
     * 2. Jika tabel kosong pasca migrate:fresh, entri default dibuat
     *    langsung ke database sehingga bersifat persisten — tidak ada
     *    konflik antara hardcode fallback dan nilai di DB.
     *
     * Catatan Saran Pengembangan (Bab 5 Laporan Akhir):
     * Metode ini melakukan query ke database setiap kali dipanggil.
     * Untuk optimasi performa pada skala produksi, implementasikan
     * Laravel Cache (Cache::remember) dengan TTL singkat (misal 5 menit)
     * agar threshold tidak di-query berulang per request.
     */
    public static function getSettings(): AgingSetting
    {
        return AgingSetting::firstOrCreate(
            ['id' => 1],
            [
                'warning_days'  => 30,
                'critical_days' => 90,
                'overdue_days'  => 180,
            ]
        );
    }
}