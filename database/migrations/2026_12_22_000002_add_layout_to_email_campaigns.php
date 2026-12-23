<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Idempotent: add only the columns that are still missing.
        if (! Schema::hasColumn('email_campaigns', 'layout_mode')) {
            Schema::table('email_campaigns', function (Blueprint $table) {
                $table->string('layout_mode', 20)->default('rich');
            });
        }
        if (! Schema::hasColumn('email_campaigns', 'newsletter_template_id')) {
            Schema::table('email_campaigns', function (Blueprint $table) {
                $table->foreignId('newsletter_template_id')->nullable()->constrained('newsletter_templates')->nullOnDelete();
            });
        }
        if (! Schema::hasColumn('email_campaigns', 'layout_blocks')) {
            Schema::table('email_campaigns', function (Blueprint $table) {
                $table->json('layout_blocks')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->dropConstrainedForeignId('newsletter_template_id');
            $table->dropColumn(['layout_mode', 'layout_blocks']);
        });
    }
};
