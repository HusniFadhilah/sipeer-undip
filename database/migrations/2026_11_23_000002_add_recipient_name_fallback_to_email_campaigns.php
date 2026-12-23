<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('email_campaigns', 'recipient_name_fallback')) {
            return; // already present (added outside migrate); keep existing data
        }

        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->string('recipient_name_fallback', 255)->nullable()->after('body');
        });
    }

    public function down(): void
    {
        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->dropColumn('recipient_name_fallback');
        });
    }
};
