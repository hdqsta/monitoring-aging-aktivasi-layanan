<?php

namespace Database\Seeders;

use App\Models\AgingSetting;
use App\Models\Region;
use App\Models\ServiceType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Aging settings
        AgingSetting::create([
            'warning_days' => 1,
            'critical_days' => 8,
            'overdue_days' => 15,
        ]);

        // Regions
        $regions = [
            ['name' => 'Sumatera Selatan', 'code' => 'SS'],
            ['name' => 'Sumatera Barat', 'code' => 'SB'],
            ['name' => 'Jambi', 'code' => 'JB'],
            ['name' => 'Bengkulu', 'code' => 'BK'],
            ['name' => 'Lampung', 'code' => 'LP'],
        ];

        foreach ($regions as $region) {
            Region::create($region);
        }

        // Service Types
        $serviceTypes = [
            ['name' => 'Internet Fiber', 'code' => 'FIBER'],
            ['name' => 'Internet Wireless', 'code' => 'WIRELESS'],
            ['name' => 'VPN', 'code' => 'VPN'],
            ['name' => 'Dedicated Line', 'code' => 'DEDICATED'],
            ['name' => 'Cloud Services', 'code' => 'CLOUD'],
        ];

        foreach ($serviceTypes as $service) {
            ServiceType::create($service);
        }

        // Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@pln.co.id',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);

        // Staff Aktivasi
        User::create([
            'name' => 'Staff Aktivasi',
            'email' => 'staff@pln.co.id',
            'password' => Hash::make('password'),
            'role' => 'Staff Aktivasi',
            'region_id' => 1,
        ]);

        // General Manager
        User::create([
            'name' => 'General Manager',
            'email' => 'gm@pln.co.id',
            'password' => Hash::make('password'),
            'role' => 'General Manager',
        ]);
    }
}
