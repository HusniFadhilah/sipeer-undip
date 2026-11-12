<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class LibreTranslateClient
{
    public function translate(string $text, string $source, string $target, string $format = 'text'): string
    {
        if ($text === '') {
            return '';
        }

        $baseUrl = rtrim((string) config('services.libretranslate.url'), '/');
        $scheme = strtolower((string) parse_url($baseUrl, PHP_URL_SCHEME));
        $host = strtolower(trim((string) parse_url($baseUrl, PHP_URL_HOST), '[]'));
        $isHttps = $scheme === 'https';
        $isLoopbackHttp = $scheme === 'http' && in_array($host, ['localhost', '127.0.0.1', '::1'], true);

        if (! filter_var($baseUrl, FILTER_VALIDATE_URL) || (! $isHttps && ! $isLoopbackHttp)) {
            throw new RuntimeException('The translation service URL is invalid.');
        }

        $tokens = [];
        $protectedText = preg_replace_callback('/\{[a-z][a-z0-9_]*\}/i', function (array $matches) use (&$tokens): string {
            $token = '__SIPEER_VAR_' . count($tokens) . '_TOKEN__';
            $tokens[$token] = $matches[0];

            return $token;
        }, $text) ?? $text;

        $response = Http::asJson()
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(30)
            ->post($baseUrl . '/translate', [
                'q' => $protectedText,
                'source' => $source,
                'target' => $target,
                'format' => $format,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('The translation service could not translate this content.');
        }

        $translated = $response->json('translatedText');
        if (! is_string($translated)) {
            throw new RuntimeException('The translation service returned an invalid response.');
        }

        foreach ($tokens as $token => $placeholder) {
            if (! str_contains($translated, $token)) {
                throw new RuntimeException('The translation service changed an email placeholder.');
            }

            $translated = str_replace($token, $placeholder, $translated);
        }

        return $translated;
    }
}
