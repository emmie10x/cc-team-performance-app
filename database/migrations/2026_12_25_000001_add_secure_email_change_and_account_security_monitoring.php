<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'session_version')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->unsignedBigInteger('session_version')->default(1)->after('email_verified_at');
            });
        }

        if (! Schema::hasTable('user_pending_email_changes')) {
            Schema::create('user_pending_email_changes', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
                $table->string('pending_email', 255)->unique();
                $table->string('code_hash', 255);
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->dateTime('expires_at');
                $table->dateTime('sent_at')->nullable();
                $table->string('requested_ip', 45)->nullable();
                $table->text('requested_user_agent')->nullable();
                $table->timestamps();
                $table->index('expires_at', 'user_pending_email_expiry_idx');
            });
        }

        if (! Schema::hasTable('account_security_events')) {
            Schema::create('account_security_events', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('event_type', 64);
                $table->string('severity', 16)->default('info');
                $table->string('old_email', 255)->nullable();
                $table->string('attempted_email', 255)->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->index(['event_type', 'created_at'], 'account_security_type_time_idx');
                $table->index(['severity', 'created_at'], 'account_security_severity_time_idx');
                $table->index(['user_id', 'created_at'], 'account_security_user_time_idx');
                $table->index(['ip_address', 'created_at'], 'account_security_ip_time_idx');
                $table->index(['attempted_email', 'created_at'], 'account_security_email_time_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('account_security_events');
        Schema::dropIfExists('user_pending_email_changes');

        if (Schema::hasColumn('users', 'session_version')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropColumn('session_version');
            });
        }
    }
};
