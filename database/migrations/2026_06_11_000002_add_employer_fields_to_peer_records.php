<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->string('position', 255)->nullable()->after('last_name');
            $table->string('company', 255)->nullable()->after('institution');
            $table->string('industry', 255)->nullable()->after('company');
        });
    }

    public function down(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->dropColumn(['position', 'company', 'industry']);
        });
    }
};
