<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_records', function (Blueprint $table) {
            $table->unsignedInteger('target_90')
                ->default(0)
                ->after('target');

            $table->integer('pending')
                ->default(0)
                ->after('achieved');

            $table->decimal('achievement_percentage', 8, 2)
                ->default(0)
                ->after('pending');

            $table->text('feedback')
                ->nullable()
                ->after('achievement_percentage');
        });
    }

    public function down(): void
    {
        Schema::table('performance_records', function (Blueprint $table) {
            $table->dropColumn([
                'target_90',
                'pending',
                'achievement_percentage',
                'feedback',
            ]);
        });
    }
};
