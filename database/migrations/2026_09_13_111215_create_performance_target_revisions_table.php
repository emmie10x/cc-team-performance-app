<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_target_revisions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('performance_target_id')
                ->constrained('performance_targets')
                ->restrictOnDelete();

            $table->unsignedInteger('old_target');

            $table->unsignedInteger('new_target');

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('reason')->nullable();

            $table->timestamps();

            $table->index(
                ['performance_target_id', 'created_at'],
                'perf_target_revisions_target_created_idx'
            );

            $table->index(
                ['changed_by', 'created_at'],
                'perf_target_revisions_user_created_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_target_revisions');
    }
};