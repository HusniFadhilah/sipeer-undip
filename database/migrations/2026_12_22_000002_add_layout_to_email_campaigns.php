<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->string('layout_mode', 20)->default('rich');
            $table->foreignId('newsletter_template_id')->nullable()->constrained('newsletter_templates')->nullOnDelete();
            $table->json('layout_blocks')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->dropConstrainedForeignId('newsletter_template_id');
            $table->dropColumn(['layout_mode', 'layout_blocks']);
        });
    }
};
