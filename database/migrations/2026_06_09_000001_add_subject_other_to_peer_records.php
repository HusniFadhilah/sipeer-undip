<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->string('broad_subject_other')->nullable()->after('broad_subject_id');
            $table->string('specific_subject_other')->nullable()->after('specific_subject_id');
        });
    }

    public function down(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->dropColumn(['broad_subject_other', 'specific_subject_other']);
        });
    }
};
