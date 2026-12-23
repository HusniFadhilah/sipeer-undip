<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Idempotent: skip a table that already has the tracking columns
        // (added outside migrate) so existing data and indexes stay untouched.
        if (! Schema::hasColumn('email_campaigns', 'open_tracking_enabled')) {
            Schema::table('email_campaigns', function (Blueprint $table) {
                // Historical campaigns were sent before a tracking pixel was added.
                $table->boolean('open_tracking_enabled')->default(false);
                $table->string('response_type', 24)->default('none');
                $table->text('response_question')->nullable();
                $table->json('response_options')->nullable();
            });
        }

        if (! Schema::hasColumn('email_campaign_recipients', 'tracking_token')) {
            Schema::table('email_campaign_recipients', function (Blueprint $table) {
                $table->string('tracking_token', 64)->nullable()->unique();
                $table->timestamp('opened_at')->nullable();
                $table->timestamp('responded_at')->nullable();
                $table->string('response_value', 191)->nullable();
                $table->text('response_message')->nullable();

                $table->index('opened_at');
                $table->index('responded_at');
            });
        }
    }

    public function down(): void
    {
        Schema::table('email_campaign_recipients', function (Blueprint $table) {
            $table->dropIndex(['opened_at']);
            $table->dropIndex(['responded_at']);
            $table->dropUnique(['tracking_token']);
            $table->dropColumn([
                'tracking_token',
                'opened_at',
                'responded_at',
                'response_value',
                'response_message',
            ]);
        });

        Schema::table('email_campaigns', function (Blueprint $table) {
            $table->dropColumn([
                'open_tracking_enabled',
                'response_type',
                'response_question',
                'response_options',
            ]);
        });
    }
};
