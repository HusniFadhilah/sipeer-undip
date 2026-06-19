<?php

namespace App\Http\Controllers;

use App\Mail\PeerNotificationMail;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use App\Models\PeerRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function index()
    {
        $campaigns = EmailCampaign::with('creator')
            ->withCount('recipients')
            ->latest()
            ->paginate(20);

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
        if ($request->filled('campaign_id')) {
            $template = EmailCampaign::find($request->integer('campaign_id'));
        }

        return view('emails.compose', compact('academicEmails', 'employerEmails', 'selectedIds', 'template'));
    }

    public function preview(Request $request)
    {
        $subject = $request->get('subject', '(Tanpa Subjek)');
        $body = $request->get('body', '');
        $recipientName = $request->get('name', 'Bapak/Ibu');

        $mailable = new PeerNotificationMail($subject, $body, $recipientName);
        return response($mailable->render())->header('Content-Type', 'text/html');
    }

    public function send(Request $request)
    {
        $request->validate([
            'subject'          => 'required|string|max:255',
            'body'             => 'required|string',
            'recipient_ids'    => 'required|array|min:1',
            'recipient_ids.*'  => 'integer|exists:peer_records,id',
        ], [
            'recipient_ids.required' => 'Pilih minimal satu penerima email.',
            'recipient_ids.min'      => 'Pilih minimal satu penerima email.',
            'subject.required'       => 'Subjek email wajib diisi.',
            'body.required'          => 'Isi email wajib diisi.',
        ]);

        set_time_limit(300);

        $records = PeerRecord::whereIn('id', $request->recipient_ids)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get(['id', 'full_name', 'first_name', 'last_name', 'email', 'peer_type']);

        $campaign = EmailCampaign::create([
            'subject' => $request->subject,
            'body' => $request->body,
            'status' => 'sending',
            'recipient_count' => $records->count(),
            'created_by' => Auth::id(),
        ]);

        $sent = [];
        $failed = [];

        foreach ($records as $record) {
            $recipientName = $record->full_name ?: trim($record->first_name.' '.$record->last_name) ?: 'Bapak/Ibu';
            $log = EmailCampaignRecipient::create([
                'email_campaign_id' => $campaign->id,
                'peer_record_id' => $record->id,
                'peer_type' => $record->peer_type,
                'recipient_name' => $recipientName,
                'recipient_email' => $record->email,
                'status' => 'pending',
            ]);

            try {
                Mail::to($record->email, $record->full_name ?: null)
                    ->send(new PeerNotificationMail(
                        $request->subject,
                        $request->body,
                        $recipientName
                    ));

                $log->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
                $sent[] = $record->email;
            } catch (\Throwable $e) {
                $log->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
                $failed[] = [
                    'email' => $record->email,
                    'name'  => $recipientName,
                    'error' => $e->getMessage(),
                ];
            }
        }

        $campaign->update([
            'status' => count($failed) === 0 ? 'completed' : (count($sent) === 0 ? 'failed' : 'partial_failed'),
            'sent_count' => count($sent),
            'failed_count' => count($failed),
            'sent_at' => now(),
        ]);

        return redirect()->route('emails.show', $campaign)
            ->with('email_sent', $sent)
            ->with('email_failed', $failed);
    }

    public function show(EmailCampaign $emailCampaign)
    {
        $emailCampaign->load('creator');

        $recipients = $emailCampaign->recipients()
            ->with('peerRecord.faculty')
            ->orderBy('status')
            ->orderBy('recipient_name')
            ->paginate(50);

        return view('emails.show', compact('emailCampaign', 'recipients'));
    }
}
