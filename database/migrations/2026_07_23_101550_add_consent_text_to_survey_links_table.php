<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('survey_links', function (Blueprint $table) {
            $table->string('consent_heading', 255)->nullable()->after('form_type');
            $table->text('consent_intro')->nullable()->after('consent_heading');
            $table->text('consent_items')->nullable()->after('consent_intro');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_links', function (Blueprint $table) {
            $table->dropColumn(['consent_heading', 'consent_intro', 'consent_items']);
        });
    }
};
