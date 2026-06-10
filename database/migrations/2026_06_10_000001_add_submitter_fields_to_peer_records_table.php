<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->string('submitter_name')->nullable()->after('notes');
            $table->string('submitter_email')->nullable()->after('submitter_name');
        });
    }

    public function down(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->dropColumn(['submitter_name', 'submitter_email']);
        });
    }
};
