<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('counsellors', function (Blueprint $table) {
            $table->string('agency_name')->nullable()->after('name');
            $table->date('doj')->nullable()->after('agency_name');
            $table->string('email')->nullable()->after('doj');
            $table->string('acknowledgment')->nullable()->after('email');

            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::table('counsellors', function (Blueprint $table) {
            $table->dropIndex(['email']);

            $table->dropColumn([
                'agency_name',
                'doj',
                'email',
                'acknowledgment',
            ]);
        });
    }
};
