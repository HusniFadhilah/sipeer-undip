<?php

namespace App\Http\Controllers;

use App\Mail\PeerNotificationMail;
use App\Models\PeerRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function compose()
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

        return view('emails.compose', compact('academicEmails', 'employerEmails'));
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
            ->get(['id', 'full_name', 'email']);

        $sent = [];
        $failed = [];

        foreach ($records as $record) {
            try {
                Mail::to($record->email, $record->full_name ?: null)
                    ->send(new PeerNotificationMail(
                        $request->subject,
                        $request->body,
                        $record->full_name ?: 'Bapak/Ibu'
                    ));
                $sent[] = $record->email;
            } catch (\Throwable $e) {
                $failed[] = [
                    'email' => $record->email,
                    'name'  => $record->full_name,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return redirect()->route('emails.compose')
            ->with('email_sent', $sent)
            ->with('email_failed', $failed);
    }
}
