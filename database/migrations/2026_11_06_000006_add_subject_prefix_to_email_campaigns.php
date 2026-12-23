<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('email_campaigns', 'subject_prefix')) {
            return; // already present (added outside migrate); keep existing data
        }

        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->string('subject_prefix', 100)->nullable()->after('subject');
        });
    }

    public function down(): void
    {
        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->dropColumn('subject_prefix');
        });
    }
};
