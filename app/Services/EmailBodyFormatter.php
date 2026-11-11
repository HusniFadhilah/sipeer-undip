<?php

namespace App\Services;

class EmailBodyFormatter
{
    private static ?\HTMLPurifier $purifier = null;

    public function formatForEditor(string $body): string
    {
        return $this->format($body);
    }

    public function format(string $body): string
    {
        if (trim($body) === '') {
            return '';
        }

        if (! preg_match('/<[a-z][^>]*>/i', $body)) {
            return $this->plainTextToHtml($body);
        }

        return $this->purifier()->purify($body);
    }

    public function render(string $body, string $recipientName, string $peerType = ''): string
    {
        return strtr($this->format($body), [
            '{name}' => htmlspecialchars($recipientName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            '{type}' => htmlspecialchars($peerType, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
        ]);
    }

    public function toPlainText(string $html): string
    {
        $html = preg_replace_callback('/<img\b[^>]*>/i', function (array $matches): string {
            if (preg_match('/\balt\s*=\s*(["\'])(.*?)\1/i', $matches[0], $altMatch)) {
                return $altMatch[2];
            }

            return '';
        }, $html) ?? $html;
        $withLineBreaks = preg_replace('/<br\s*\/?\s*>/i', "\n", $html);
        $withLineBreaks = preg_replace('/<\/(?:p|div|li|blockquote|h[1-6])>/i', "\n", $withLineBreaks ?? $html);
        $text = html_entity_decode(strip_tags($withLineBreaks ?? $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace("/\n{3,}/", "\n\n", $text) ?? $text);
    }

    private function plainTextToHtml(string $text): string
    {
        $paragraphs = preg_split('/(?:\r\n|\r|\n){2,}/', trim($text)) ?: [];

        return collect($paragraphs)
            ->map(fn (string $paragraph) => '<p>' . nl2br(e(trim($paragraph)), false) . '</p>')
            ->implode('');
    }

    private function purifier(): \HTMLPurifier
    {
        if (self::$purifier) {
            return self::$purifier;
        }

        $config = \HTMLPurifier_Config::createDefault();
        $config->set('HTML.Allowed', 'p[style],div[style],span[style],br,strong,b,em,i,u,s,strike,ul,ol,li,blockquote[style],h1[style],h2[style],h3[style],a[href|title|style],img[src|alt|width|height|style]');
        $config->set('CSS.AllowedProperties', [
            'background-color', 'color', 'font-family', 'font-size', 'font-style',
            'font-weight', 'line-height', 'text-align', 'text-decoration',
            'vertical-align',
        ]);
        $config->set('URI.AllowedSchemes', [
            'http' => true,
            'https' => true,
            'mailto' => true,
        ]);
        $config->set('Cache.SerializerPath', storage_path('framework/cache'));

        return self::$purifier = new \HTMLPurifier($config);
    }
}
