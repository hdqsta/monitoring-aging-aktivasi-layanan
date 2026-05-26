<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unmapped_region_logs', function (Blueprint $table) {
            $table->id();
            $table->string('raw_string', 150)->unique();
            $table->integer('attempt_count')->default(1);
            $table->timestamp('last_seen_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unmapped_region_logs');
    }
};
