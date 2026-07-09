<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('survey_links', function (Blueprint $table) {
            $table->string('visibility_scope', 20)->default('global')->after('form_type');
            $table->boolean('show_in_faculty_menu')->default(false)->after('is_active');
        });

        Schema::create('survey_link_faculties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_link_id')->constrained('survey_links')->cascadeOnDelete();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['survey_link_id', 'faculty_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_link_faculties');

        Schema::table('survey_links', function (Blueprint $table) {
            $table->dropColumn(['visibility_scope', 'show_in_faculty_menu']);
        });
    }
};
