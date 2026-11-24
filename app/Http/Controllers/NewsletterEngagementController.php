<?php

namespace App\Http\Controllers;

use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class NewsletterEngagementController extends Controller
{
    public function open(string $token)
    {
        $recipient = EmailCampaignRecipient::with('campaign')
            ->where('tracking_token', $token)
            ->first();

        if ($recipient && $recipient->campaign?->open_tracking_enabled) {
            $now = now();
            DB::table('email_campaign_recipients')
                ->where('id', $recipient->id)
                ->whereNull('opened_at')
                ->update(['opened_at' => $now, 'updated_at' => $now]);
        }

        $pixel = base64_decode('R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=', true);

        return response($pixel ?: '')
            ->header('Content-Type', 'image/gif')
            ->header('Content-Length', (string) strlen($pixel ?: ''))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('X-Content-Type-Options', 'nosniff');
    }

    public function responseForm(Request $request, string $token)
    {
        $recipient = $this->recipientForToken($token);
        $campaign = $recipient->campaign;
        abort_if(! $campaign || $campaign->response_type === 'none', 404);

        $choices = $this->responseChoices($campaign);
        $selectedChoice = (string) $request->query('choice', '');
        if (! array_key_exists($selectedChoice, $choices)) {
            $selectedChoice = '';
        }

        return response()
            ->view('public.newsletter-response', compact('campaign', 'recipient', 'choices', 'selectedChoice'))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function submitResponse(Request $request, string $token)
    {
        $recipient = $this->recipientForToken($token);
        $campaign = $recipient->campaign;
        abort_if(! $campaign || $campaign->response_type === 'none', 404);

        $message = $request->input('response_message');
        if (is_string($message)) {
            $message = strip_tags($message);
            $message = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $message) ?? $message;
            $request->merge(['response_message' => $message]);
        }

        $rules = [
            'response_message' => [$campaign->response_type === 'message' ? 'required' : 'nullable', 'string', 'max:10000'],
        ];

        if ($campaign->response_type === 'yes_no') {
            $rules['response_value'] = ['bail', 'required', 'string', Rule::in(['yes', 'no'])];
        } elseif ($campaign->response_type === 'options') {
            $rules['response_value'] = ['bail', 'required', 'string', Rule::in($campaign->response_options ?? [])];
        }

        $validated = $request->validate($rules, [
            'response_value.required' => __('app.newsletter_response_choose'),
            'response_message.required' => __('app.newsletter_response_message_required'),
        ]);

        $recipient->forceFill([
            'response_value' => $validated['response_value'] ?? null,
            'response_message' => trim((string) ($validated['response_message'] ?? '')) ?: null,
            'responded_at' => now(),
        ])->save();

        return response()
            ->view('public.newsletter-response-success', compact('campaign'))
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function image(string $filename): BinaryFileResponse
    {
        abort_unless(preg_match('/^[a-f0-9-]{36}\.(?:jpg|png|gif|webp)$/i', $filename), 404);

        $path = 'newsletter-images/' . $filename;
        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        return response()->file($disk->path($path), [
            'Content-Type' => $disk->mimeType($path) ?: 'application/octet-stream',
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function recipientForToken(string $token): EmailCampaignRecipient
    {
        return EmailCampaignRecipient::with('campaign')
            ->where('tracking_token', $token)
            ->firstOrFail();
    }

    /** @return array<string, string> */
    private function responseChoices(EmailCampaign $campaign): array
    {
        return match ($campaign->response_type) {
            'yes_no' => [
                'yes' => __('app.newsletter_response_yes'),
                'no' => __('app.newsletter_response_no'),
            ],
            'options' => collect($campaign->response_options ?? [])
                ->mapWithKeys(fn (string $option) => [$option => $option])
                ->all(),
            default => [],
        };
    }
}
