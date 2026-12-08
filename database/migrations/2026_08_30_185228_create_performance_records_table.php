<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('team_id')
                ->constrained('teams')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('counsellor_id')
                ->constrained('counsellors')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('upload_batch_id')
                ->nullable()
                ->constrained('upload_batches')
                ->nullOnDelete();

            $table->date('reporting_date');

            $table->unsignedInteger('target')->default(0);

            $table->unsignedInteger('achieved')->default(0);

            $table->unsignedInteger('total_applications')->default(0);

            $table->unsignedInteger('paid_applications')->default(0);

            $table->timestamps();

            $table->index([
                'academic_year_id',
                'reporting_date',
            ]);

            $table->index([
                'team_id',
                'reporting_date',
            ]);

            $table->index([
                'counsellor_id',
                'reporting_date',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_records');
    }
};
