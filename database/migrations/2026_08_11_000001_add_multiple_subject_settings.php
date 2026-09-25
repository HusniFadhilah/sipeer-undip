<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('import_column_settings', function (Blueprint $table) {
            $table->boolean('allows_multiple')->default(false)->after('is_required');
        });
    }

    public function down(): void
    {
        Schema::table('import_column_settings', function (Blueprint $table) {
            $table->dropColumn('allows_multiple');
        });
    }
};
