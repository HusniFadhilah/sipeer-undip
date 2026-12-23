<?php

use App\Services\NewsletterTemplateDefaults;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const NAME = 'Season\'s Greetings';

    /**
     * Gives the built-in "Season's Greetings" system template its bold/italic markup now that the
     * Text block supports it. Touches only the `text` value of the text block of that one system
     * row, and only while that text has no markup yet, so it is safe to run more than once.
     */
    public function up(): void
    {
        if (! Schema::hasTable('newsletter_templates')) {
            return;
        }

        $row = DB::table('newsletter_templates')->where('name', self::NAME)->where('is_system', true)->first();
        $default = collect(NewsletterTemplateDefaults::all())->firstWhere('name', self::NAME);
        if ($row === null || $default === null) {
            return;
        }

        $defaultText = collect($default['blocks'])->firstWhere('type', 'text')['text'] ?? null;
        $blocks = json_decode((string) $row->blocks, true);
        if (! is_array($blocks) || $defaultText === null) {
            return;
        }

        $changed = false;
        foreach ($blocks as $i => $block) {
            if (($block['type'] ?? null) === 'text' && ! str_contains((string) ($block['text'] ?? ''), '*')) {
                $blocks[$i]['text'] = $defaultText;
                $changed = true;
                break;
            }
        }

        if ($changed) {
            DB::table('newsletter_templates')->where('id', $row->id)->update([
                'blocks' => json_encode($blocks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Formatting only; nothing to undo.
    }
};
