<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->string('title', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('peer_records')->whereRaw('CHAR_LENGTH(title) > 50')->exists()) {
            throw new RuntimeException('Cannot shrink peer_records.title to 50 characters while longer titles exist.');
        }

        Schema::table('peer_records', function (Blueprint $table) {
            $table->string('title', 50)->nullable()->change();
        });
    }
};
