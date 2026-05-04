<?php

namespace Database\Seeders;

use App\Models\AgingSetting;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Aging settings
        AgingSetting::create([
            'warning_days' => 30,
            'critical_days' => 90,
            'overdue_days' => 180,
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

        // Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@pln.co.id',
            'password' => Hash::make('password'),
            'role' => 'Admin',
        ]);

        // Officer
        User::create([
            'name' => 'Officer',
            'email' => 'officer@pln.co.id',
            'password' => Hash::make('password'),
            'role' => 'Officer',
            'region_id' => 1,
        ]);

        // Manager
        User::create([
            'name' => 'Manager',
            'email' => 'manager@pln.co.id',
            'password' => Hash::make('password'),
            'role' => 'Manager',
        ]);
    }
}
