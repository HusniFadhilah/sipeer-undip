<?php

use App\Services\NewsletterTemplateDefaults;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const NAME = 'Season\'s Greetings';

    /**
     * Insert-only: adds the built-in "Season's Greetings" system template to databases that
     * were seeded before it existed. It never updates or deletes an existing row.
     */
    public function up(): void
    {
        if (! Schema::hasTable('newsletter_templates')) {
            return;
        }

        if (DB::table('newsletter_templates')->where('name', self::NAME)->exists()) {
            return;
        }

        $template = collect(NewsletterTemplateDefaults::all())->firstWhere('name', self::NAME);
        if ($template === null) {
            return;
        }

        $now = now();
        DB::table('newsletter_templates')->insert([
            'name' => $template['name'],
            'blocks' => json_encode($template['blocks'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'style' => json_encode($template['style'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'is_system' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        DB::table('newsletter_templates')->where('name', self::NAME)->where('is_system', true)->delete();
    }
};
