<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_targets', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Academic Year
            |--------------------------------------------------------------------------
            |
            | Every target belongs to an academic year such as 2025-26 or
            | 2026-27.
            |
            */
            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Team
            |--------------------------------------------------------------------------
            |
            | Required for both team targets and counsellor targets.
            | Keeping the team here preserves the team context even if a
            | counsellor changes teams later.
            |
            */
            $table->foreignId('team_id')
                ->constrained('teams')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Counsellor
            |--------------------------------------------------------------------------
            |
            | NULL = team-level target.
            | Filled = counsellor-specific target.
            |
            */
            $table->foreignId('counsellor_id')
                ->nullable()
                ->constrained('counsellors')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Target Scope
            |--------------------------------------------------------------------------
            |
            | season_team
            |     Full academic-year target for a team.
            |
            | monthly_team
            |     Target for a team in a particular month.
            |
            | monthly_counsellor
            |     Target for an individual counsellor in a particular month.
            |
            */
            $table->string('target_scope', 40);

            /*
            |--------------------------------------------------------------------------
            | Target Month
            |--------------------------------------------------------------------------
            |
            | NULL for seasonal targets.
            | First day of month for monthly targets.
            |
            | Example:
            | 2026-10-01 = October 2026
            |
            */
            $table->date('target_month')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Target Value
            |--------------------------------------------------------------------------
            |
            | Application/count target.
            |
            */
            $table->unsignedInteger('target');

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            |
            | Draft:
            |     Target is being prepared.
            |
            | Approved:
            |     Official management target.
            |
            */
            $table->string('status', 20)->default('draft');

            /*
            |--------------------------------------------------------------------------
            | Audit
            |--------------------------------------------------------------------------
            */
            $table->foreignId('set_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('notes')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index(
                [
                    'academic_year_id',
                    'target_scope',
                    'target_month',
                ],
                'perf_targets_year_scope_month_idx'
            );

            $table->index(
                [
                    'team_id',
                    'target_month',
                ],
                'perf_targets_team_month_idx'
            );

            $table->index(
                [
                    'counsellor_id',
                    'target_month',
                ],
                'perf_targets_counsellor_month_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_targets');
    }
};