<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_links', function (Blueprint $table) {
            $table->id();
            $table->enum('peer_type', ['academic', 'employer']);
            $table->string('token', 100)->unique();
            $table->string('label')->nullable();
            $table->string('survey_title')->nullable();
            $table->enum('form_type', ['nominate', 'self'])->default('nominate');
            $table->string('consent_heading', 255)->nullable();
            $table->text('consent_intro')->nullable();
            $table->text('consent_items')->nullable();
            $table->string('visibility_scope', 20)->default('global');
            $table->boolean('is_active')->default(true);
            $table->boolean('show_in_faculty_menu')->default(false);
            $table->foreignId('created_by')->nullable();
            $table->timestamps();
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
        Schema::dropIfExists('survey_links');
    }
};
