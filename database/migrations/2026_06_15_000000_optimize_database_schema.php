<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Alter users table
        DB::statement("ALTER TABLE users MODIFY name VARCHAR(70) NOT NULL");
        DB::statement("ALTER TABLE users MODIFY email VARCHAR(70) NOT NULL");
        DB::statement("ALTER TABLE users MODIFY ptl_name VARCHAR(70) NULL");
        DB::statement("ALTER TABLE users MODIFY remember_token VARCHAR(80) NULL");

        // Alter regions table
        DB::statement("ALTER TABLE regions MODIFY name VARCHAR(30) NOT NULL");
        DB::statement("ALTER TABLE regions MODIFY code VARCHAR(10) NOT NULL");

        // Alter projects table
        DB::statement("ALTER TABLE projects MODIFY project_number VARCHAR(30) NOT NULL");
        DB::statement("ALTER TABLE projects MODIFY customer_name VARCHAR(100) NOT NULL");
        DB::statement("ALTER TABLE projects MODIFY product_name VARCHAR(70) NULL");
        DB::statement("ALTER TABLE projects MODIFY mutation_type VARCHAR(25) NULL");
        DB::statement("ALTER TABLE projects MODIFY pa_status VARCHAR(20) NULL");

        // Alter region_mappings table
        DB::statement("ALTER TABLE region_mappings MODIFY pic_sub_bidang_value VARCHAR(80) NOT NULL");

        // Alter report_downloads table
        DB::statement("ALTER TABLE report_downloads MODIFY filename VARCHAR(100) NOT NULL");

        // Alter activity_logs table
        DB::statement("ALTER TABLE activity_logs MODIFY log_name VARCHAR(70) NULL");
        DB::statement("ALTER TABLE activity_logs MODIFY subject_type VARCHAR(80) NULL");
        DB::statement("ALTER TABLE activity_logs MODIFY causer_type VARCHAR(80) NULL");

        // Alter notifications table
        DB::statement("ALTER TABLE notifications MODIFY type VARCHAR(100) NOT NULL");
        DB::statement("ALTER TABLE notifications MODIFY notifiable_type VARCHAR(80) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original sizes (rollback path)
        DB::statement("ALTER TABLE users MODIFY name VARCHAR(100) NOT NULL");
        DB::statement("ALTER TABLE users MODIFY email VARCHAR(150) NOT NULL");
        DB::statement("ALTER TABLE users MODIFY ptl_name VARCHAR(100) NULL");
        DB::statement("ALTER TABLE users MODIFY remember_token VARCHAR(100) NULL");

        DB::statement("ALTER TABLE regions MODIFY name VARCHAR(100) NOT NULL");
        DB::statement("ALTER TABLE regions MODIFY code VARCHAR(20) NOT NULL");

        DB::statement("ALTER TABLE projects MODIFY project_number VARCHAR(50) NOT NULL");
        DB::statement("ALTER TABLE projects MODIFY customer_name VARCHAR(150) NOT NULL");
        DB::statement("ALTER TABLE projects MODIFY product_name VARCHAR(100) NULL");
        DB::statement("ALTER TABLE projects MODIFY mutation_type VARCHAR(50) NULL");
        DB::statement("ALTER TABLE projects MODIFY pa_status VARCHAR(50) NULL");

        DB::statement("ALTER TABLE region_mappings MODIFY pic_sub_bidang_value VARCHAR(150) NOT NULL");

        DB::statement("ALTER TABLE report_downloads MODIFY filename VARCHAR(200) NOT NULL");

        DB::statement("ALTER TABLE activity_logs MODIFY log_name VARCHAR(100) NULL");
        DB::statement("ALTER TABLE activity_logs MODIFY subject_type VARCHAR(150) NULL");
        DB::statement("ALTER TABLE activity_logs MODIFY causer_type VARCHAR(150) NULL");

        DB::statement("ALTER TABLE notifications MODIFY type VARCHAR(255) NOT NULL");
        DB::statement("ALTER TABLE notifications MODIFY notifiable_type VARCHAR(255) NOT NULL");
    }
};
