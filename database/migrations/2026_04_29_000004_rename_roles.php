<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Expand enum to include new values alongside old ones
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Staff Aktivasi', 'General Manager', 'PTL', 'Officer', 'Executive') DEFAULT 'Officer'");

        // Step 2: Rename existing records
        DB::table('users')->where('role', 'Staff Aktivasi')->update(['role' => 'Officer']);
        DB::table('users')->where('role', 'General Manager')->update(['role' => 'Executive']);

        // Step 3: Remove old enum values
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Officer', 'PTL', 'Executive') DEFAULT 'Officer'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Officer', 'PTL', 'Executive', 'Staff Aktivasi', 'General Manager') DEFAULT 'Staff Aktivasi'");

        DB::table('users')->where('role', 'Officer')->update(['role' => 'Staff Aktivasi']);
        DB::table('users')->where('role', 'Executive')->update(['role' => 'General Manager']);

        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Staff Aktivasi', 'General Manager', 'PTL') DEFAULT 'Staff Aktivasi'");
    }
};
