<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_column_settings', function (Blueprint $table) {
            $table->id();
            $table->string('context')->default('academic_excel');
            $table->string('column_key');
            $table->string('label');
            $table->boolean('is_required')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['context', 'column_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_column_settings');
    }
};
