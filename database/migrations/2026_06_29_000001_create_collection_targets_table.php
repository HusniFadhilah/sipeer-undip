<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_targets', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->foreignId('faculty_id')->nullable();
            $table->string('peer_type', 20)->default('academic');
            $table->unsignedInteger('target_total')->nullable();
            $table->boolean('is_active')->default(false);
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['year', 'faculty_id', 'peer_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_targets');
    }
};
