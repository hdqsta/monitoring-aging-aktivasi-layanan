<?php

namespace Database\Seeders;

use App\Models\AgingSetting;
use Illuminate\Database\Seeder;

class AgingSettingSeeder extends Seeder
{
    /**
     * Inisialisasi data threshold aging sesuai SLA PLN ICON PLUS:
     * - On Track  : 0–30 hari
     * - Warning   : 31–90 hari
     * - Critical  : 91–180 hari
     * - Overdue   : > 180 hari
     *
     * Menggunakan updateOrCreate sehingga aman dieksekusi berulang kali
     * (idempotent) tanpa menghasilkan duplikasi data.
     */
    public function run(): void
    {
        AgingSetting::updateOrCreate(
            ['id' => 1],
            [
                'warning_days'  => 30,
                'critical_days' => 90,
                'overdue_days'  => 180,
            ]
        );
    }
}
