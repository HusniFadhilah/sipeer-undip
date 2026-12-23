<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Idempotent: when the column already exists its values are live data.
        // Skip the whole migration, including the backfill, so nothing is overwritten.
        if (Schema::hasColumn('peer_records', 'data_source')) {
            return;
        }

        Schema::table('peer_records', function (Blueprint $table) {
            $table->string('data_source', 32)->default('unknown')->index()->after('upload_batch_id');
        });

        DB::table('peer_records')
            ->whereNotNull('upload_batch_id')
            ->update(['data_source' => 'excel_import']);

        DB::table('peer_records')
            ->whereNull('upload_batch_id')
            ->whereNotNull('created_by')
            ->update(['data_source' => 'web_manual']);

        DB::table('peer_records')
            ->whereNull('upload_batch_id')
            ->whereNull('created_by')
            ->whereNotNull('submitter_email')
            ->whereRaw('LOWER(TRIM(submitter_email)) = LOWER(TRIM(email))')
            ->update(['data_source' => 'survey_self']);

        DB::table('peer_records')
            ->whereNull('upload_batch_id')
            ->whereNull('created_by')
            ->whereNotNull('submitter_email')
            ->where(function ($query) {
                $query->whereRaw('LOWER(TRIM(submitter_email)) <> LOWER(TRIM(email))')
                    ->orWhereNull('email');
            })
            ->update(['data_source' => 'survey_nomination']);
    }

    public function down(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->dropIndex(['data_source']);
            $table->dropColumn('data_source');
        });
    }
};
