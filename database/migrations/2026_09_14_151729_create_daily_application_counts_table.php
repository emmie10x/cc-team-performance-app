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
        Schema::create('daily_application_counts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('counsellor_id')
                ->constrained('counsellors')
                ->restrictOnDelete();

            $table->foreignId('team_id')
                ->constrained('teams')
                ->restrictOnDelete();

            $table->date('application_date');

            $table->unsignedInteger('application_count')
                ->default(0);

            $table->foreignId('entered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['application_date', 'counsellor_id'],
                'daily_application_counts_date_counsellor_unique'
            );

            $table->index(
                ['application_date', 'team_id'],
                'daily_application_counts_date_team_index'
            );

            $table->index(
                ['counsellor_id', 'application_date'],
                'daily_application_counts_counsellor_date_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_application_counts');
    }
};