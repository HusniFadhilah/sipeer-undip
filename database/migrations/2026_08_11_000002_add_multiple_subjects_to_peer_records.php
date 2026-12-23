<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Idempotent: some databases already received these columns outside migrate.
        if (! Schema::hasColumn('peer_records', 'broad_subject_ids')) {
            Schema::table('peer_records', function (Blueprint $table) {
                $table->json('broad_subject_ids')->nullable()->after('broad_subject_id');
            });
        }
        if (! Schema::hasColumn('peer_records', 'specific_subject_ids')) {
            Schema::table('peer_records', function (Blueprint $table) {
                $table->json('specific_subject_ids')->nullable()->after('specific_subject_id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->dropColumn(['broad_subject_ids', 'specific_subject_ids']);
        });
    }
};
