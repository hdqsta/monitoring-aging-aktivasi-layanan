<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the role enum to include 'PTL'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Staff Aktivasi', 'General Manager', 'PTL') DEFAULT 'Staff Aktivasi'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum values
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Staff Aktivasi', 'General Manager') DEFAULT 'Staff Aktivasi'");
    }
};
