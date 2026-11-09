<?php

namespace App\Http\Controllers;

use App\Jobs\SendPeerEmailJob;
use App\Mail\PeerNotificationMail;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignAttachment;
use App\Models\EmailCampaignRecipient;
use App\Models\PeerRecord;
use App\Models\NewsletterSenderAccount;
use App\Services\AuditLogService;
use App\Services\EmailBodyFormatter;
use App\Services\NewsletterSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
            ->latest()
            ->get();

        return view('emails.index', compact('campaigns'));
    }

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
    }

    public function preview(Request $request, EmailBodyFormatter $bodyFormatter)
    {
        $request->validate([
            'subject_prefix' => ['nullable', 'string', 'max:100', 'not_regex:/[\r\n]/'],
            'from_name' => ['nullable', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'sender_account_id' => ['nullable', 'integer', Rule::exists('newsletter_sender_accounts', 'id')],
        ]);
        $subjectPrefix = trim((string) $request->input('subject_prefix', ''));
        $subject = trim((string) ($request->input('subject') ?? '')) ?: __('app.newsletter_without_subject');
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
    {
        $request->validate([
            'subject'           => 'required|string|max:255',
            'subject_prefix'    => ['nullable', 'string', 'max:100', 'not_regex:/[\r\n]/'],
            'from_name'         => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/'],
            'sender_account_id' => ['nullable', 'integer', Rule::exists('newsletter_sender_accounts', 'id')->where('is_active', true)]