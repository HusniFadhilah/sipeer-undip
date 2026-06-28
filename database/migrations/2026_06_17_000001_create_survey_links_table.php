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
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_links');
    }
};
