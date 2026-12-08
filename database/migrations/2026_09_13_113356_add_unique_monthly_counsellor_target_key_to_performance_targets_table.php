<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_targets', function (Blueprint $table) {
            $table->unique(
                [
                    'academic_year_id',
                    'counsellor_id',
                    'target_scope',
                    'target_month',
                ],
                'perf_targets_monthly_counsellor_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('performance_targets', function (Blueprint $table) {
            $table->dropUnique(
                'perf_targets_monthly_counsellor_unique'
            );
        });
    }
};