<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faculty_downloads', function (Blueprint $table) {
            $table->string('thumbnail_filename')->nullable()->after('stored_filename');
            $table->boolean('show_as_popup')->default(false)->after('is_active');
        });

        Schema::create('download_popup_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('download_id')->constrained('faculty_downloads')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['download_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('download_popup_views');

        Schema::table('faculty_downloads', function (Blueprint $table) {
            $table->dropColumn(['thumbnail_filename', 'show_as_popup']);
        });
    }
};
