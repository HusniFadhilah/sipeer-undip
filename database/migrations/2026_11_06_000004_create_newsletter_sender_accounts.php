<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Idempotent: never recreate the table (it may hold SMTP accounts) or re-add the FK columns.
        if (! Schema::hasTable('newsletter_sender_accounts')) {
            Schema::create('newsletter_sender_accounts', function (Blueprint $table) {
                $table->id();
                $table->string('label');
                $table->string('from_address');
                $table->string('from_name');
                $table->string('host');
                $table->unsignedInteger('port')->default(587);
                $table->string('encryption', 20)->default('starttls');
                $table->string('username');
                $table->text('password');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
        foreach (['email_campaigns', 'email_campaign_recipients'] as $name) {
            if (Schema::hasColumn($name, 'sender_account_id')) {
                continue;
            }
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('sender_account_id')->nullable()->constrained('newsletter_sender_accounts')->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (['email_campaign_recipients', 'email_campaigns'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropConstrainedForeignId('sender_account_id');
            });
        }
        Schema::dropIfExists('newsletter_sender_accounts');
    }
};
