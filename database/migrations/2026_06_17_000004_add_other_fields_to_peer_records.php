<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->string('position_other', 255)->nullable()->after('position');
            $table->string('industry_other', 255)->nullable()->after('industry');
        });
    }

    public function down(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->dropColumn(['position_other', 'industry_other']);
        });
    }
};
