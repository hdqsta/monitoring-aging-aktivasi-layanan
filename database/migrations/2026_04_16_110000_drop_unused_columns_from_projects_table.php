<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Drop foreign keys first
            $table->dropForeign(['region_id']);
            $table->dropForeign(['service_type_id']);
            $table->dropForeign(['created_by']);

            $table->dropColumn([
                'region_id',
                'service_type_id',
                'service_id',
                'installation_status',
                'bai_date',
                'baa_date',
                'rab_value',
                'sbu_owner',
                'kp_owner',
                'sbunode',
                'kpnode',
                'provisioning_date',
                'mutation_status',
                'remarks',
                'details',
                'pic',
                'phone',
                'email',
                'completion_date',
            ]);
        });
    }

    public function down(): void
    {
        // Cannot undo - data would be lost
    }
};
