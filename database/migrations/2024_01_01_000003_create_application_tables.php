<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Add foreign key for users.region_id after regions exists
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('region_id')->references('id')->on('regions')->onDelete('set null');
        });

        Schema::create('service_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_number')->unique(); // IDPA
            $table->string('customer_name'); // customerName
            $table->foreignId('region_id')->nullable()->constrained();
            $table->foreignId('service_type_id')->nullable()->constrained();
            $table->string('product_name')->nullable(); // namaProduk
            $table->text('address')->nullable(); // alamat
            $table->string('service_id')->nullable(); // SERVICEID
            $table->string('mutation_type')->nullable(); // jenisMutasi
            $table->date('target_activation')->nullable(); // TargetAktivasi
            $table->string('installation_status')->nullable(); // statusInstalasiKorporat
            $table->string('pa_status')->nullable(); // statusPA
            $table->string('ptl_name')->nullable(); // namaPTL
            $table->text('ptl_disposition')->nullable(); // Disposisi PTL
            $table->string('ptl_confirmation')->nullable(); // Konfirmasi PTL
            $table->text('pa_constraint')->nullable(); // Kendala PA
            $table->date('target_rfs')->nullable(); // Target RFS
            $table->date('created_date')->nullable(); // CREATEDDATE
            $table->datetime('created_on')->nullable(); // CREATEDON
            $table->date('bai_date')->nullable(); // tanggalBAI
            $table->date('baa_date')->nullable(); // tanggalBAA
            $table->decimal('rab_value', 15, 2)->nullable(); // hargaRab
            $table->string('sbu_owner')->nullable(); // SBUOWNER
            $table->string('kp_owner')->nullable(); // KPOWNER
            $table->string('sbunode')->nullable(); // SBUNODE
            $table->string('kpnode')->nullable(); // KPNODE
            $table->date('provisioning_date')->nullable(); // tanggalProvisioning
            $table->string('mutation_status')->nullable(); // Status Pekerjaan
            $table->text('remarks')->nullable(); // Remark Project
            $table->integer('aging')->nullable(); // Aging
            $table->text('details')->nullable(); // JSON untuk kolom tambahan
            $table->string('pic')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->date('target_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->enum('status', ['On Progress', 'Terkendala', 'Selesai'])->default('On Progress');
            $table->text('notes')->nullable();
            $table->integer('aging_days')->default(0);
            $table->enum('aging_level', ['On Track', 'Warning', 'Critical', 'Overdue'])->default('On Track');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('project_constraints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->enum('category', ['Keterlambatan Material', 'Koordinasi Tim', 'Masalah Teknis', 'Perizinan', 'Lainnya']);
            $table->text('description');
            $table->boolean('is_resolved')->default(false);
            $table->text('resolution_notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('aging_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('warning_days')->default(1);
            $table->integer('critical_days')->default(8);
            $table->integer('overdue_days')->default(15);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aging_settings');
        Schema::dropIfExists('project_constraints');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('service_types');
        Schema::dropIfExists('regions');
    }
};
