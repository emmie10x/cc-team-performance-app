<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_assistance_attachments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('assistance_request_id')
                ->constrained('admin_assistance_requests')
                ->cascadeOnDelete();
            $table->foreignId('uploaded_by_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('original_name', 255);
            $table->string('stored_path', 255)->unique();
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size_bytes');
            $table->timestamp('expires_at');
            $table->timestamps();

            $table->index('expires_at', 'aaa_expiry_idx');
            $table->index(['assistance_request_id', 'expires_at'], 'aaa_request_expiry_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_assistance_attachments');
    }
};
