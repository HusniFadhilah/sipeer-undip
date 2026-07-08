<?php

namespace App\Http\Controllers;

use App\Jobs\SendPeerEmailJob;
use App\Mail\PeerNotificationMail;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignAttachment;
use App\Models\EmailCampaignRecipient;
use App\Models\PeerRecord;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmailController extends Controller
{
    public const MAX_ATTACHMENTS = 5;
    public const MAX_ATTACHMENT_KB = 10240; // 10 MB per file
    public const ALLOWED_ATTACHMENT_MIMES = 'pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,csv,txt,zip';

    public function index()
    {
        $campaigns = EmailCampaign::with('creator')
            ->latest()
            ->get();

        return view('emails.index', compact('campaigns'));
    }

    public function compose(Request $request)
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

        return view('emails.compose', compact('academicEmails', 'employerEmails', 'selectedIds', 'template', 'templateAttachments'));
    }

    public function preview(Request $request)
    {
        $subject = trim((string) ($request->input('subject') ?? '')) ?: __('app.newsletter_without_subject');
        $body = (string) ($request->input('body') ?? '');
        $recipientName = trim((string) ($request->input('name') ?? '')) ?: 'Bapak/Ibu';
        $peerType = trim((string) ($request->input('type') ?? ''));

        $mailable = new PeerNotificationMail(
            $subject,
            $this->renderEmailBody($body, $recipientName, $peerType),
            $recipientName
        );
        return response($mailable->render())->header('Content-Type', 'text/html');
    }

    public function send(Request $request)
    {
        $request->validate([
            'subject'           => 'required|string|max:255',
            'body'              => 'required|string',
            'recipient_ids'     => 'required|array|min:1',
            'recipient_ids.*'   => 'integer|exists:peer_records,id',
            'attachments'       => 'nullable|array|max:' . self::MAX_ATTACHMENTS,
            'attachments.*'     => 'file|max:' . self::MAX_ATTACHMENT_KB . '|mimes:' . self::ALLOWED_ATTACHMENT_MIMES,
        ], [
            'recipient_ids.required' => __('app.newsletter_choose_min_recipient'),
            'recipient_ids.min'      => __('app.newsletter_choose_min_recipient'),
            'subject.required'       => __('app.newsletter_subject_required'),
            'body.required'          => __('app.newsletter_body_required'),
            'attachments.max'        => __('app.newsletter_attachment_max_files', ['count' => self::MAX_ATTACHMENTS]),
            'attachments.*.max'      => __('app.newsletter_attachment_max_size', ['size' => self::MAX_ATTACHMENT_KB / 1024]),
            'attachments.*.mimes'    => __('app.newsletter_attachment_invalid_type'),
        ]);

        $records = PeerRecord::whereIn('id', $request->recipient_ids)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get(['id', 'full_name', 'first_name', 'last_name', 'email', 'peer_type']);

        $campaign = EmailCampaign::create([
            'subject'         => $request->subject,
            'body'            => $request->body,
            'status'          => 'sending',
            'recipient_count' => $records->count(),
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
                'recipient_name'    => $recipientName,
                'recipient_email'   => $record->email,
                'status'            => 'pending',
            ]);

            SendPeerEmailJob::dispatch($log, $request->subject, $request->body);
        }

        AuditLogService::log('send_newsletter', 'EmailCampaign', $campaign->id, [
            'recipient_count'  => $records->count(),
            'attachment_count' => $campaign->attachments()->count(),
        ]);

        return redirect()->route('emails.show', $campaign)
            ->with('queued', $records->count());
    }

    public function show(EmailCampaign $emailCampaign)
    {
        $emailCampaign->load('creator', 'attachments');

        $recipients = $emailCampaign->recipients()
            ->with('peerRecord.faculty')
            ->orderBy('status')
            ->orderBy('recipient_name')
            ->paginate(50);

        return view('emails.show', compact('emailCampaign', 'recipients'));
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
        ]);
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

    private function renderEmailBody(string $body, string $recipientName, string $peerType = ''): string
    {
        return strtr($body, [
            '{name}' => $recipientName,
            '{type}' => $peerType,
        ]);
    }
}
