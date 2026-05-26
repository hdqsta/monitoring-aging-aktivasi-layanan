<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('region_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('pic_sub_bidang_value', 150)->unique();
            $table->foreignId('region_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('region_mappings');
    }
};
