<?php

use App\Services\NewsletterTemplateDefaults;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Idempotent: never recreate the table or re-seed the system templates.
        if (Schema::hasTable('newsletter_templates')) {
            return;
        }

        Schema::create('newsletter_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->json('blocks');
            $table->json('style');
            $table->boolean('is_system')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        $now = now();
        foreach (NewsletterTemplateDefaults::all() as $template) {
            DB::table('newsletter_templates')->insert([
                'name' => $template['name'],
                'blocks' => json_encode($template['blocks'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'style' => json_encode($template['style'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'is_system' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_templates');
    }
};
