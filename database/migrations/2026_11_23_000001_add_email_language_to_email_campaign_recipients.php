<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('email_campaign_recipients', 'email_language')) {
            return; // already present (added outside migrate); keep existing data
        }

        Schema::table('email_campaign_recipients', function (Blueprint $table) {
            $table->string('email_language', 2)->nullable()->after('recipient_email');
        });
    }

    public function down(): void
    {
        Schema::table('email_campaign_recipients', function (Blueprint $table) {
            $table->dropColumn('email_language');
        });
    }
};
