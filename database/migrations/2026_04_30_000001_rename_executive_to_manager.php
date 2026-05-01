<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Expand enum to include 'Manager' alongside 'Executive'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Officer', 'PTL', 'Executive', 'Manager') DEFAULT 'Officer'");

        // Step 2: Rename existing records
        DB::table('users')->where('role', 'Executive')->update(['role' => 'Manager']);

        // Step 3: Remove 'Executive' from enum
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Officer', 'PTL', 'Manager') DEFAULT 'Officer'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Officer', 'PTL', 'Manager', 'Executive') DEFAULT 'Officer'");
        DB::table('users')->where('role', 'Manager')->update(['role' => 'Executive']);
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Officer', 'PTL', 'Executive') DEFAULT 'Officer'");
    }
};
