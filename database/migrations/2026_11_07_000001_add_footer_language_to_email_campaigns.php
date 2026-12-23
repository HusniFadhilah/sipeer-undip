<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('email_campaigns', 'footer_language')) {
            return; // already present (added outside migrate); keep existing data
        }

        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->string('footer_language', 2)->default('id')->after('body');
        });
    }

    public function down(): void
    {
        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->dropColumn('footer_language');
        });
    }
};
