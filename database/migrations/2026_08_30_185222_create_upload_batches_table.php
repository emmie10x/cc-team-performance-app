<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('upload_batches', function (Blueprint $table) {
            $table->id();

            $table->string('file_name');

            $table->string('file_hash')->nullable()->index();

            $table->enum('upload_frequency', [
                'daily',
                'weekly',
                'monthly',
            ]);

            $table->unsignedInteger('records_count')->default(0);

            $table->enum('status', [
                'processing',
                'completed',
                'failed',
            ])->default('processing');

            $table->text('error_message')->nullable();

            $table->timestamp('uploaded_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('upload_batches');
    }
};
