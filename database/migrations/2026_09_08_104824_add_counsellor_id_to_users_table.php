<?php

use App\Models\Counsellor;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('counsellor_id')
                ->nullable()
                ->after('is_active')
                ->constrained('counsellors')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['counsellor_id']);
            $table->dropColumn('counsellor_id');
        });
    }
};