<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('upload_batches', function (Blueprint $table) {
            $table->date('reporting_date')
                ->after('file_name');

            $table->enum('upload_frequency', [
                'daily',
                'weekly',
                'monthly',
            ])->change();
        });
    }

    public function down(): void
    {
        Schema::table('upload_batches', function (Blueprint $table) {
            $table->dropColumn('reporting_date');
        });
    }
};
