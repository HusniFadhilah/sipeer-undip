<?php

namespace App\Http\Controllers;

use App\Jobs\SendPeerEmailJob;
use App\Mail\PeerNotificationMail;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignAttachment;
use App\Models\EmailCampaignRecipient;
use App\Models\PeerRecord;
use App\Models\NewsletterSenderAccount;
use App\Models\NewsletterSenderAccount;
use App\Services\AuditLogService;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterSender;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EmailController extends Controller
{
    public const MAX_ATTACHMENTS = 5;
    public const MAX_ATTACHMENT_KB = 10240; // 10 MB per file
    public const ALLOWED_ATTACHMENT_MIMES = 'pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,csv,txt,zip';

    public function index()
    {
        $campaigns = EmailCampaign::with('creator')
            ->withCount([
                'recipients as opened_count' => fn ($query) => $query->whereNotNull('opened_at'),
                'recipients as responded_count' => fn ($query) => $query->whereNotNull('responded_at'),
                'recipients as cancelled_count' => fn ($query) => $query->where('status', 'cancelled'),
                'recipients as processing_count' => fn ($query) => $query->where('status', 'processing'),
            ])
            ->withCount([
                'recipients as opened_count' => fn ($query) => $query->whereNotNull('opened_at'),
                'recipients as responded_count' => fn ($query) => $query->whereNotNull('responded_at'),
                'recipients as cancelled_count' => fn ($query) => $query->where('status', 'cancelled'),
                'recipients as processing_count' => fn ($query) => $query->where('status', 'processing'),
            ])
            ->latest()
            ->get();

        return view('emails.index', compact('campaigns'));
    }

    public function compose(Request $request, EmailBodyFormatter $bodyFormatter)
    public function compose(Request $request, EmailBodyFormatter $bodyFormatter)
    {
        $academicEmails = PeerRecord::whereNotNull('email')
            ->where('email', '!=', '')
            ->where('peer_type', 'academic')
            ->with('faculty')
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'first_name', 'last_name', 'email', 'peer_type', 'faculty_id', 'institution']);

        $employerEmails = PeerRecord::whereNotNull('email')
            ->where('email', '!=', '')
            ->where('peer_type', 'employer')
            ->with('faculty')
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'first_name', 'last_name', 'email', 'peer_type', 'faculty_id', 'company']);

        $selectedIds = collect($request->input('recipient_ids', $request->input('ids', [])))
            ->filter()
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $template = null;
        $templateAttachments = collect();
        if ($request->filled('campaign_id')) {
            $template = EmailCampaign::find($request->integer('campaign_id'));
            $templateAttachments = $template?->attachments ?? collect();
        }

        $savedSubjectPrefix = trim((string) ($template?->subject_prefix ?? ''));
        $templateSubject = (string) ($template?->subject ?? '');
        if ($savedSubjectPrefix !== '' && str_starts_with($templateSubject, $savedSubjectPrefix)) {
            $templateSubject = ltrim(substr($templateSubject, strlen($savedSubjectPrefix)));
        }
        $templateSubject = old('subject', $templateSubject);
        $templateSubjectPrefix = old(
            'subject_prefix',
            $savedSubjectPrefix !== '' ? $savedSubjectPrefix : config('newsletter.default_subject_prefix', '[DIPONEGORO]')
        );

        $initialBody = $request->session()->getOldInput('body', $template?->body ?? '');
        $initialBodyHtml = $bodyFormatter->formatForEditor((string) $initialBody);
        $senderAddresses = app(NewsletterSender::class)->addresses();
        $senderAccounts = NewsletterSenderAccount::where('is_active', true)->orderBy('label')->get(['id', 'label', 'from_address', 'from_name']);
        $responseType = old('response_type', $template?->response_type ?? 'none');
        $responseQuestion = old('response_question', $template?->response_question ?? '');
        $responseOptionsText = old('response_options', implode("\n", $template?->response_options ?? []));
        $openTrackingEnabled = (bool) old('open_tracking_enabled', true);

        return view('emails.compose', compact('academicEmails', 'employerEmails', 'selectedIds', 'template', 'templateAttachments', 'initialBodyHtml', 'senderAddresses', 'senderAccounts', 'responseType', 'responseQuestion', 'responseOptionsText', 'openTrackingEnabled', 'templateSubject', 'templateSubjectPrefix'));
        $savedSubjectPrefix = trim((string) ($template?->subject_prefix ?? ''));
        $templateSubject = (string) ($template?->subject ?? '');
        if ($savedSubjectPrefix !== '' && str_starts_with($templateSubject, $savedSubjectPrefix)) {
            $templateSubject = ltrim(substr($templateSubject, strlen($savedSubjectPrefix)));
        }
        $templateSubject = old('subject', $templateSubject);
        $templateSubjectPrefix = old(
            'subject_prefix',
            $savedSubjectPrefix !== '' ? $savedSubjectPrefix : config('newsletter.default_subject_prefix', '[DIPONEGORO]')
        );

        $initialBody = $request->session()->getOldInput('body', $template?->body ?? '');
        $initialBodyHtml = $bodyFormatter->formatForEditor((string) $initialBody);
        $senderAddresses = app(NewsletterSender::class)->addresses();
        $senderAccounts = NewsletterSenderAccount::where('is_active', true)->orderBy('label')->get(['id', 'label', 'from_address', 'from_name']);
        $responseType = old('response_type', $template?->response_type ?? 'none');
        $responseQuestion = old('response_question', $template?->response_question ?? '');
        $responseOptionsText = old('response_options', implode("\n", $template?->response_options ?? []));
        $openTrackingEnabled = (bool) old('open_tracking_enabled', true);

        return view('emails.compose', compact('academicEmails', 'employerEmails', 'selectedIds', 'template', 'templateAttachments', 'initialBodyHtml', 'senderAddresses', 'senderAccounts', 'responseType', 'responseQuestion', 'responseOptionsText', 'openTrackingEnabled', 'templateSubject', 'templateSubjectPrefix'));
    }

    public function preview(Request $request, EmailBodyFormatter $bodyFormatter)
    public function preview(Request $request, EmailBodyFormatter $bodyFormatter)
    {
        $request->validate([
            'subject_prefix' => ['nullable', 'string', 'max:100', 'not_regex:/[\r\n]/'],
            'from_name' => ['nullable', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'sender_account_id' => ['nullable', 'integer', Rule::exists('newsletter_sender_accounts', 'id')],
        ]);
        $subjectPrefix = trim((string) $request->input('subject_prefix', ''));
        $request->validate([
            'subject_prefix' => ['nullable', 'string', 'max:100', 'not_regex:/[\r\n]/'],
            'from_name' => ['nullable', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'sender_account_id' => ['nullable', 'integer', Rule::exists('newsletter_sender_accounts', 'id')],
        ]);
        $subjectPrefix = trim((string) $request->input('subject_prefix', ''));
        $subject = trim((string) ($request->input('subject') ?? '')) ?: __('app.newsletter_without_subject');
        $subject = $subjectPrefix !== '' ? $subjectPrefix . ' ' . $subject : $subject;
        $subject = $subjectPrefix !== '' ? $subjectPrefix . ' ' . $subject : $subject;
        $body = (string) ($request->input('body') ?? '');
        $recipientName = trim((string) ($request->input('name') ?? '')) ?: 'Bapak/Ibu';
        $peerType = trim((string) ($request->input('type') ?? ''));
        $responseType = in_array($request->input('response_type'), ['yes_no', 'options', 'message'], true)
            ? $request->input('response_type')
            : 'none';
        $responseOptions = $this->normalizeResponseOptions((string) $request->input('response_options', ''));
        $senderAddress = app(NewsletterSender::class)->addresses()[$peerType] ?? config('mail.from.address');
        if ($request->filled('sender_account_id')) {
            $senderAddress = NewsletterSenderAccount::findOrFail($request->integer('sender_account_id'))->from_address;
        }
        $responseType = in_array($request->input('response_type'), ['yes_no', 'options', 'message'], true)
            ? $request->input('response_type')
            : 'none';
        $responseOptions = $this->normalizeResponseOptions((string) $request->input('response_options', ''));
        $senderAddress = app(NewsletterSender::class)->addresses()[$peerType] ?? config('mail.from.address');
        if ($request->filled('sender_account_id')) {
            $senderAddress = NewsletterSenderAccount::findOrFail($request->integer('sender_account_id'))->from_address;
        }

        $mailable = new PeerNotificationMail(
            $subject,
            $bodyFormatter->render($body, $recipientName, $peerType),
            $recipientName,
            fromAddress: $senderAddress,
            fromName: $request->input('from_name'),
            responseType: $responseType,
            responseQuestion: $request->input('response_question'),
            responseOptions: $responseOptions,
            responsePreview: $responseType !== 'none',
            footerLanguage: app()->getLocale(),
        );
        return response($mailable->render())->header('Content-Type', 'text/html');
    }

    public function uploadEditorImage(Request $request)
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'],
        ]);

        $file = $validated['image'];
        $extension = match ($file->getMimeType()) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            default => throw ValidationException::withMessages([
                'image' => __('app.newsletter_editor_image_error'),
            ]),
        };
        $filename = Str::uuid() . '.' . $extension;

        if (! Storage::disk('public')->putFileAs('newsletter-images', $file, $filename)) {
            throw new \RuntimeException('Unable to save newsletter image.');
        }

        return response()->json(['url' => route('newsletter.image', $filename)]);
    }

    public function send(Request $request, EmailBodyFormatter $bodyFormatter)
    public function uploadEditorImage(Request $request)
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'],
        ]);

        $file = $validated['image'];
        $extension = match ($file->getMimeType()) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            default => throw ValidationException::withMessages([
                'image' => __('app.newsletter_editor_image_error'),
            ]),
        };
        $filename = Str::uuid() . '.' . $extension;

        if (! Storage::disk('public')->putFileAs('newsletter-images', $file, $filename)) {
            throw new \RuntimeException('Unable to save newsletter image.');
        }

        return response()->json(['url' => route('newsletter.image', $filename)]);
    }

    public function send(Request $request, EmailBodyFormatter $bodyFormatter)
    {
        $request->validate([
            'subject'           => 'required|string|max:255',
            'subject_prefix'    => ['nullable', 'string', 'max:100', 'not_regex:/[\r\n]/'],
            'from_name'         => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'sender_account_id' => ['nullable', 'integer', Rule::exists('newsletter_sender_accounts', 'id')->where('is_active', true)],
            'body'              => 'required|string|max:100000',
            'open_tracking_enabled' => 'sometimes|boolean',
            'response_type'     => ['required', Rule::in(['none', 'yes_no', 'options', 'message'])],
            'response_question' => [Rule::requiredIf($request->input('response_type', 'none') !== 'none'), 'nullable', 'string', 'max:500'],
            'response_options'  => [Rule::requiredIf($request->input('response_type') === 'options'), 'nullable', 'string', 'max:1500'],
            'recipient_ids'     => 'nullable|array',
            'subject_prefix'    => ['nullable', 'string', 'max:100', 'not_regex:/[\r\n]/'],
            'from_name'         => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'sender_account_id' => ['nullable', 'integer', Rule::exists('newsletter_sender_accounts', 'id')->where('is_active', true)],
            'body'              => 'required|string|max:100000',
            'open_tracking_enabled' => 'sometimes|boolean',
            'response_type'     => ['required', Rule::in(['none', 'yes_no', 'options', 'message'])],
            'response_question' => [Rule::requiredIf($request->input('response_type', 'none') !== 'none'), 'nullable', 'string', 'max:500'],
            'response_options'  => [Rule::requiredIf($request->input('response_type') === 'options'), 'nullable', 'string', 'max:1500'],
            'recipient_ids'     => 'nullable|array',
            'recipient_ids.*'   => 'integer|exists:peer_records,id',
            'custom_emails'     => 'nullable|string|max:50000',
            'custom_emails'     => 'nullable|string|max:50000',
            'attachments'       => 'nullable|array|max:' . self::MAX_ATTACHMENTS,
            'attachments.*'     => 'file|max:' . self::MAX_ATTACHMENT_KB . '|mimes:' . self::ALLOWED_ATTACHMENT_MIMES,
        ], [
            'subject.required'       => __('app.newsletter_subject_required'),
            'body.required'          => __('app.newsletter_body_required'),
            'response_question.required' => __('app.newsletter_response_question_required'),
            'response_options.required' => __('app.newsletter_response_options_invalid'),
            'response_question.required' => __('app.newsletter_response_question_required'),
            'response_options.required' => __('app.newsletter_response_options_invalid'),
            'attachments.max'        => __('app.newsletter_attachment_max_files', ['count' => self::MAX_ATTACHMENTS]),
            'attachments.*.max'      => __('app.newsletter_attachment_max_size', ['size' => self::MAX_ATTACHMENT_KB / 1024]),
            'attachments.*.mimes'    => __('app.newsletter_attachment_invalid_type'),
        ]);

        $subjectPrefix = trim((string) $request->input('subject_prefix', ''));
        $fullSubject = trim((string) $request->input('subject'));
        if ($subjectPrefix !== '') {
            $fullSubject = $subjectPrefix . ' ' . $fullSubject;
        }
        if (mb_strlen($fullSubject) > 255) {
            throw ValidationException::withMessages([
                'subject_prefix' => __('app.newsletter_subject_prefix_too_long'),
            ]);
        }

        $customEmails = $this->normalizeCustomEmails((string) $request->input('custom_emails', ''));

        $body = $bodyFormatter->format((string) $request->input('body'));
        if (trim($bodyFormatter->toPlainText($body)) === '' && ! preg_match('/<img\b[^>]*\bsrc=/i', $body)) {
            return back()->withErrors(['body' => __('app.newsletter_body_required')])->withInput();
        }

        $responseType = $request->string('response_type')->toString();
        $responseOptions = $this->normalizeResponseOptions((string) $request->input('response_options', ''));
        if ($responseType === 'options' && (
            count($responseOptions) < 2
            || count($responseOptions) > 10
            || collect($responseOptions)->contains(fn (string $option) => mb_strlen($option) > 191)
        )) {
            throw ValidationException::withMessages([
                'response_options' => __('app.newsletter_response_options_invalid'),
            ]);
        }

        $records = PeerRecord::whereIn('id', $request->input('recipient_ids', []) ?: [])
        $subjectPrefix = trim((string) $request->input('subject_prefix', ''));
        $fullSubject = trim((string) $request->input('subject'));
        if ($subjectPrefix !== '') {
            $fullSubject = $subjectPrefix . ' ' . $fullSubject;
        }
        if (mb_strlen($fullSubject) > 255) {
            throw ValidationException::withMessages([
                'subject_prefix' => __('app.newsletter_subject_prefix_too_long'),
            ]);
        }

        $customEmails = $this->normalizeCustomEmails((string) $request->input('custom_emails', ''));

        $body = $bodyFormatter->format((string) $request->input('body'));
        if (trim($bodyFormatter->toPlainText($body)) === '' && ! preg_match('/<img\b[^>]*\bsrc=/i', $body)) {
            return back()->withErrors(['body' => __('app.newsletter_body_required')])->withInput();
        }

        $responseType = $request->string('response_type')->toString();
        $responseOptions = $this->normalizeResponseOptions((string) $request->input('response_options', ''));
        if ($responseType === 'options' && (
            count($responseOptions) < 2
            || count($responseOptions) > 10
            || collect($responseOptions)->contains(fn (string $option) => mb_strlen($option) > 191)
        )) {
            throw ValidationException::withMessages([
                'response_options' => __('app.newsletter_response_options_invalid'),
            ]);
        }

        $records = PeerRecord::whereIn('id', $request->input('recipient_ids', []) ?: [])
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get(['id', 'full_name', 'first_name', 'last_name', 'email', 'peer_type']);

        $selectedEmailKeys = $records->pluck('email')->map(fn ($email) => mb_strtolower(trim($email)))->all();
        $customEmails = array_values(array_filter(
            $customEmails,
            fn ($email) => ! in_array(mb_strtolower($email), $selectedEmailKeys, true)
        ));

        if ($records->isEmpty() && $customEmails === []) {
            throw ValidationException::withMessages([
                'recipient_ids' => __('app.newsletter_choose_min_recipient'),
            ]);
        }

        if ($customEmails !== [] && ! $request->filled('sender_account_id')) {
            throw ValidationException::withMessages([
                'sender_account_id' => __('app.newsletter_custom_sender_required'),
            ]);
        }

        $senders = [];
        foreach ($records->pluck('peer_type')->unique() as $type) {
            try {
                $senders[$type] = app(NewsletterSender::class)->resolve(
                    $type, $request->input('from_name'), $request->filled('sender_account_id') ? $request->integer('sender_account_id') : null
                );
            } catch (\RuntimeException $exception) {
                throw ValidationException::withMessages([
                    'sender' => __('app.newsletter_sender_unavailable', ['type' => ucfirst($type)]),
                ]);
            }
        }

        $customSender = null;
        if ($customEmails !== []) {
            try {
                $customSender = app(NewsletterSender::class)->resolve(
                    null,
                    $request->input('from_name'),
                    $request->integer('sender_account_id')
                );
            } catch (\RuntimeException $exception) {
                throw ValidationException::withMessages([
                    'sender' => __('app.newsletter_sender_unavailable', ['type' => __('app.newsletter_manual')]),
                ]);
            }
        }

        $selectedEmailKeys = $records->pluck('email')->map(fn ($email) => mb_strtolower(trim($email)))->all();
        $customEmails = array_values(array_filter(
            $customEmails,
            fn ($email) => ! in_array(mb_strtolower($email), $selectedEmailKeys, true)
        ));

        if ($records->isEmpty() && $customEmails === []) {
            throw ValidationException::withMessages([
                'recipient_ids' => __('app.newsletter_choose_min_recipient'),
            ]);
        }

        if ($customEmails !== [] && ! $request->filled('sender_account_id')) {
            throw ValidationException::withMessages([
                'sender_account_id' => __('app.newsletter_custom_sender_required'),
            ]);
        }

        $senders = [];
        foreach ($records->pluck('peer_type')->unique() as $type) {
            try {
                $senders[$type] = app(NewsletterSender::class)->resolve(
                    $type, $request->input('from_name'), $request->filled('sender_account_id') ? $request->integer('sender_account_id') : null
                );
            } catch (\RuntimeException $exception) {
                throw ValidationException::withMessages([
                    'sender' => __('app.newsletter_sender_unavailable', ['type' => ucfirst($type)]),
                ]);
            }
        }

        $customSender = null;
        if ($customEmails !== []) {
            try {
                $customSender = app(NewsletterSender::class)->resolve(
                    null,
                    $request->input('from_name'),
                    $request->integer('sender_account_id')
                );
            } catch (\RuntimeException $exception) {
                throw ValidationException::withMessages([
                    'sender' => __('app.newsletter_sender_unavailable', ['type' => __('app.newsletter_manual')]),
                ]);
            }
        }

        $campaign = EmailCampaign::create([
            'subject'         => $fullSubject,
            'subject_prefix'  => $subjectPrefix !== '' ? $subjectPrefix : null,
            'body'            => $body,
            'footer_language' => in_array(app()->getLocale(), ['id', 'en'], true) ? app()->getLocale() : 'id',
            'from_name'       => trim($request->input('from_name')),
            'sender_account_id' => $request->input('sender_account_id'),
            'open_tracking_enabled' => $request->boolean('open_tracking_enabled', true),
            'response_type'   => $responseType,
            'response_question' => $responseType === 'none' ? null : trim((string) $request->input('response_question')),
            'response_options' => $responseType === 'options' ? $responseOptions : null,
            'status'          => 'sending',
            'recipient_count' => $records->count() + count($customEmails),
            'recipient_count' => $records->count() + count($customEmails),
            'sent_count'      => 0,
            'failed_count'    => 0,
            'created_by'      => Auth::id(),
        ]);

        foreach ($request->file('attachments', []) as $file) {
            $stored = $this->storeAttachment($file);

            EmailCampaignAttachment::create([
                'email_campaign_id' => $campaign->id,
                'original_filename' => $file->getClientOriginalName(),
                'stored_filename'   => $stored,
                'file_size'         => $file->getSize(),
                'mime_type'         => $file->getMimeType(),
                'uploaded_by'       => Auth::id(),
            ]);
        }

        foreach ($records as $record) {
            $recipientName = $record->full_name ?: trim($record->first_name . ' ' . $record->last_name) ?: 'Bapak/Ibu';

            $log = EmailCampaignRecipient::create([
                'email_campaign_id' => $campaign->id,
                'peer_record_id'    => $record->id,
                'peer_type'         => $record->peer_type,
                'sender_account_id' => $senders[$record->peer_type]['account_id'],
                'sender_account_id' => $senders[$record->peer_type]['account_id'],
                'recipient_name'    => $recipientName,
                'recipient_email'   => $record->email,
                'status'            => 'pending',
                'tracking_token'    => Str::random(64),
                'tracking_token'    => Str::random(64),
            ]);

            SendPeerEmailJob::dispatch($log, $fullSubject, $campaign->body);
        }

        foreach ($customEmails as $email) {
            $log = EmailCampaignRecipient::create([
                'email_campaign_id' => $campaign->id,
                'peer_record_id'    => null,
                'peer_type'         => null,
                'sender_account_id' => $customSender['account_id'],
                'recipient_name'    => null,
                'recipient_email'   => $email,
                'status'            => 'pending',
                'tracking_token'    => Str::random(64),
            ]);

            SendPeerEmailJob::dispatch($log, $fullSubject, $campaign->body);
            SendPeerEmailJob::dispatch($log, $fullSubject, $campaign->body);
        }

        foreach ($customEmails as $email) {
            $log = EmailCampaignRecipient::create([
                'email_campaign_id' => $campaign->id,
                'peer_record_id'    => null,
                'peer_type'         => null,
                'sender_account_id' => $customSender['account_id'],
                'recipient_name'    => null,
                'recipient_email'   => $email,
                'status'            => 'pending',
                'tracking_token'    => Str::random(64),
            ]);

            SendPeerEmailJob::dispatch($log, $fullSubject, $campaign->body);
        }

        $queuedCount = $records->count() + count($customEmails);

        $queuedCount = $records->count() + count($customEmails);

        AuditLogService::log('send_newsletter', 'EmailCampaign', $campaign->id, [
            'recipient_count'  => $queuedCount,
            'custom_recipient_count' => count($customEmails),
            'recipient_count'  => $queuedCount,
            'custom_recipient_count' => count($customEmails),
            'attachment_count' => $campaign->attachments()->count(),
        ]);

        return redirect()->route('emails.show', $campaign)
            ->with('queued', $queuedCount);
            ->with('queued', $queuedCount);
    }

    public function show(EmailCampaign $emailCampaign)
    {
        $emailCampaign->load('creator', 'attachments');

        $openedCount = $emailCampaign->recipients()->whereNotNull('opened_at')->count();
        $respondedCount = $emailCampaign->recipients()->whereNotNull('responded_at')->count();
        $cancelledCount = $emailCampaign->recipients()->where('status', 'cancelled')->count();
        $pendingCount = $emailCampaign->recipients()->whereIn('status', ['pending', 'processing'])->count();
        $openRate = $emailCampaign->sent_count > 0 ? round($openedCount / $emailCampaign->sent_count * 100) : 0;
        $responseRate = $emailCampaign->sent_count > 0 ? round($respondedCount / $emailCampaign->sent_count * 100) : 0;
        $responseBreakdown = $emailCampaign->recipients()
            ->selectRaw('response_value, COUNT(*) as total')
            ->whereNotNull('responded_at')
            ->groupBy('response_value')
            ->orderByDesc('total')
            ->get();

        $openedCount = $emailCampaign->recipients()->whereNotNull('opened_at')->count();
        $respondedCount = $emailCampaign->recipients()->whereNotNull('responded_at')->count();
        $cancelledCount = $emailCampaign->recipients()->where('status', 'cancelled')->count();
        $pendingCount = $emailCampaign->recipients()->whereIn('status', ['pending', 'processing'])->count();
        $openRate = $emailCampaign->sent_count > 0 ? round($openedCount / $emailCampaign->sent_count * 100) : 0;
        $responseRate = $emailCampaign->sent_count > 0 ? round($respondedCount / $emailCampaign->sent_count * 100) : 0;
        $responseBreakdown = $emailCampaign->recipients()
            ->selectRaw('response_value, COUNT(*) as total')
            ->whereNotNull('responded_at')
            ->groupBy('response_value')
            ->orderByDesc('total')
            ->get();

        $recipients = $emailCampaign->recipients()
            ->with('peerRecord.faculty')
            ->orderBy('status')
            ->orderBy('recipient_name')
            ->paginate(50);

        return view('emails.show', compact('emailCampaign', 'recipients', 'openedCount', 'respondedCount', 'cancelledCount', 'pendingCount', 'openRate', 'responseRate', 'responseBreakdown'));
        return view('emails.show', compact('emailCampaign', 'recipients', 'openedCount', 'respondedCount', 'cancelledCount', 'pendingCount', 'openRate', 'responseRate', 'responseBreakdown'));
    }

    public function progress(EmailCampaign $emailCampaign)
    {
        $emailCampaign->refresh();

        return response()->json([
            'status'          => $emailCampaign->status,
            'recipient_count' => $emailCampaign->recipient_count,
            'sent_count'      => $emailCampaign->sent_count,
            'failed_count'    => $emailCampaign->failed_count,
            'pending_count'   => $emailCampaign->recipients()->where('status', 'pending')->count(),
            'processing_count' => $emailCampaign->recipients()->where('status', 'processing')->count(),
            'cancelled_count' => $emailCampaign->recipients()->where('status', 'cancelled')->count(),
            'opened_count'    => $emailCampaign->recipients()->whereNotNull('opened_at')->count(),
            'responded_count' => $emailCampaign->recipients()->whereNotNull('responded_at')->count(),
        ]);
    }

    public function cancel(EmailCampaign $emailCampaign)
    {
        $result = DB::transaction(function () use ($emailCampaign) {
            $campaign = EmailCampaign::query()
                ->whereKey($emailCampaign->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($campaign->status !== 'sending') {
                return ['cancelled' => false, 'pending' => 0, 'processing' => 0];
            }

            $pendingCount = $campaign->recipients()->where('status', 'pending')->count();
            $processingCount = $campaign->recipients()->where('status', 'processing')->count();

            $campaign->recipients()
                ->where('status', 'pending')
                ->update(['status' => 'cancelled', 'updated_at' => now()]);
            $campaign->update(['status' => 'cancelled']);

            AuditLogService::log('cancel_newsletter_send', 'EmailCampaign', $campaign->id, [
                'cancelled_pending_count' => $pendingCount,
                'already_processing_count' => $processingCount,
            ]);

            return ['cancelled' => true, 'pending' => $pendingCount, 'processing' => $processingCount];
        });

        if (! $result['cancelled']) {
            return back()->with('info', __('app.newsletter_cancel_unavailable'));
        }

        return redirect()->route('emails.show', $emailCampaign)
            ->with('success', __('app.newsletter_cancelled', [
                'count' => $result['pending'],
                'processing' => $result['processing'],
            ]));
    }

    public function destroy(EmailCampaign $emailCampaign)
    {
        $result = DB::transaction(function () use ($emailCampaign) {
            $campaign = EmailCampaign::query()
                ->whereKey($emailCampaign->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $processingCount = $campaign->recipients()->where('status', 'processing')->count();
            if ($campaign->status === 'sending' || $processingCount > 0) {
                return false;
            }

            AuditLogService::log('delete_newsletter_campaign', 'EmailCampaign', $campaign->id, [
                'recipient_count' => $campaign->recipient_count,
                'sent_count' => $campaign->sent_count,
                'failed_count' => $campaign->failed_count,
            ]);

            $campaign->delete();

            return true;
        });

        if (! $result) {
            return back()->with('error', __('app.newsletter_delete_active_blocked'));
        }

        return redirect()->route('emails.index')->with('success', __('app.newsletter_deleted'));
            'processing_count' => $emailCampaign->recipients()->where('status', 'processing')->count(),
            'cancelled_count' => $emailCampaign->recipients()->where('status', 'cancelled')->count(),
            'opened_count'    => $emailCampaign->recipients()->whereNotNull('opened_at')->count(),
            'responded_count' => $emailCampaign->recipients()->whereNotNull('responded_at')->count(),
        ]);
    }

    public function cancel(EmailCampaign $emailCampaign)
    {
        $result = DB::transaction(function () use ($emailCampaign) {
            $campaign = EmailCampaign::query()
                ->whereKey($emailCampaign->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($campaign->status !== 'sending') {
                return ['cancelled' => false, 'pending' => 0, 'processing' => 0];
            }

            $pendingCount = $campaign->recipients()->where('status', 'pending')->count();
            $processingCount = $campaign->recipients()->where('status', 'processing')->count();

            $campaign->recipients()
                ->where('status', 'pending')
                ->update(['status' => 'cancelled', 'updated_at' => now()]);
            $campaign->update(['status' => 'cancelled']);

            AuditLogService::log('cancel_newsletter_send', 'EmailCampaign', $campaign->id, [
                'cancelled_pending_count' => $pendingCount,
                'already_processing_count' => $processingCount,
            ]);

            return ['cancelled' => true, 'pending' => $pendingCount, 'processing' => $processingCount];
        });

        if (! $result['cancelled']) {
            return back()->with('info', __('app.newsletter_cancel_unavailable'));
        }

        return redirect()->route('emails.show', $emailCampaign)
            ->with('success', __('app.newsletter_cancelled', [
                'count' => $result['pending'],
                'processing' => $result['processing'],
            ]));
    }

    public function destroy(EmailCampaign $emailCampaign)
    {
        $result = DB::transaction(function () use ($emailCampaign) {
            $campaign = EmailCampaign::query()
                ->whereKey($emailCampaign->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $processingCount = $campaign->recipients()->where('status', 'processing')->count();
            if ($campaign->status === 'sending' || $processingCount > 0) {
                return false;
            }

            AuditLogService::log('delete_newsletter_campaign', 'EmailCampaign', $campaign->id, [
                'recipient_count' => $campaign->recipient_count,
                'sent_count' => $campaign->sent_count,
                'failed_count' => $campaign->failed_count,
            ]);

            $campaign->delete();

            return true;
        });

        if (! $result) {
            return back()->with('error', __('app.newsletter_delete_active_blocked'));
        }

        return redirect()->route('emails.index')->with('success', __('app.newsletter_deleted'));
    }

    public function retryFailed(EmailCampaign $emailCampaign)
    {
        $failed = $emailCampaign->recipients()->where('status', 'failed')->get();

        if ($failed->isEmpty()) {
            return back()->with('info', __('app.newsletter_no_failed_recipient'));
        }

        $emailCampaign->update([
            'status'      => 'sending',
            'failed_count' => 0,
        ]);

        foreach ($failed as $recipient) {
            $recipient->update(['status' => 'pending', 'error_message' => null]);
            SendPeerEmailJob::dispatch($recipient, $emailCampaign->subject, $emailCampaign->body);
        }

        return back()->with('retried', $failed->count());
    }

    public function downloadAttachment(EmailCampaign $emailCampaign, EmailCampaignAttachment $attachment)
    {
        if ($attachment->email_campaign_id !== $emailCampaign->id) {
            abort(404);
        }

        if (!Storage::disk('local')->exists($attachment->storagePath())) {
            abort(404, __('admin.file_not_found'));
        }

        AuditLogService::log('download_newsletter_attachment', 'EmailCampaignAttachment', $attachment->id);

        return Storage::disk('local')->download($attachment->storagePath(), $attachment->original_filename);
    }

    private function storeAttachment($file): string
    {
        $ext = $file->getClientOriginalExtension();
        $stored = Str::uuid() . '.' . $ext;

        Storage::disk('local')->putFileAs('email-attachments', $file, $stored);

        return $stored;
    }

    /** @return array<int, string> */
    private function normalizeResponseOptions(string $input): array
    {
        $options = preg_split('/\r\n|\r|\n/', $input) ?: [];
        $normalized = [];
        $seen = [];

        foreach ($options as $option) {
            $option = trim($option);
            if ($option === '') {
                continue;
            }

            $key = mb_strtolower($option);
            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $normalized[] = $option;
        }

        return $normalized;
    }

    /** @return array<int, string> */
    private function normalizeCustomEmails(string $input): array
    {
        $tokens = preg_split('/[,;\s]+/u', trim($input), -1, PREG_SPLIT_NO_EMPTY);
        if ($tokens === false) {
            throw ValidationException::withMessages([
                'custom_emails' => __('app.newsletter_custom_email_invalid'),
            ]);
        }

        $emails = [];
        foreach ($tokens as $email) {
            $email = trim($email);
            if (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                throw ValidationException::withMessages([
                    'custom_emails' => __('app.newsletter_custom_email_invalid'),
                ]);
            }

            $emails[mb_strtolower($email)] ??= $email;
        }

        if (count($emails) > 500) {
            throw ValidationException::withMessages([
                'custom_emails' => __('app.newsletter_custom_email_limit'),
            ]);
        }

        return array_values($emails);
    }

    /** @return array<int, string> */
    private function normalizeResponseOptions(string $input): array
    {
        $options = preg_split('/\r\n|\r|\n/', $input) ?: [];
        $normalized = [];
        $seen = [];

        foreach ($options as $option) {
            $option = trim($option);
            if ($option === '') {
                continue;
            }

            $key = mb_strtolower($option);
            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $normalized[] = $option;
        }

        return $normalized;
    }

    /** @return array<int, string> */
    private function normalizeCustomEmails(string $input): array
    {
        $tokens = preg_split('/[,;\s]+/u', trim($input), -1, PREG_SPLIT_NO_EMPTY);
        if ($tokens === false) {
            throw ValidationException::withMessages([
                'custom_emails' => __('app.newsletter_custom_email_invalid'),
            ]);
        }

        $emails = [];
        foreach ($tokens as $email) {
            $email = trim($email);
            if (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                throw ValidationException::withMessages([
                    'custom_emails' => __('app.newsletter_custom_email_invalid'),
                ]);
            }

            $emails[mb_strtolower($email)] ??= $email;
        }

        if (count($emails) > 500) {
            throw ValidationException::withMessages([
                'custom_emails' => __('app.newsletter_custom_email_limit'),
            ]);
        }

        return array_values($emails);
    }

}
