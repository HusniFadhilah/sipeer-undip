<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->string('faculty_contact_person')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('peer_records', function (Blueprint $table) {
            $table->dropColumn('faculty_contact_person');
        });
    }
};
