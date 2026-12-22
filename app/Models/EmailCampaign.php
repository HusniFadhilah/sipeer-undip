<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class EmailCampaign extends Model
{
    protected $fillable = [
        'subject',
        'subject_prefix',
        'subject_prefix',
        'body',
        'recipient_name_fallback',
        'footer_language',
        'from_name',
        'sender_account_id',
        'open_tracking_enabled',
        'response_type',
        'response_question',
        'response_options',
        'layout_mode',
        'newsletter_template_id',
        'layout_blocks',
        'status',
        'recipient_count',
        'sent_count',
        'failed_count',
        'created_by',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'open_tracking_enabled' => 'boolean',
        'response_options' => 'array',
        'layout_blocks' => 'array',
        'open_tracking_enabled' => 'boolean',
        'response_options' => 'array',
    ];

    protected static function booted(): void
    {
        static::deleting(function (EmailCampaign $campaign) {
            foreach ($campaign->attachments as $attachment) {
                $usedByAnotherCampaign = EmailCampaignAttachment::query()
                    ->where('stored_filename', $attachment->stored_filename)
                    ->where('email_campaign_id', '!=', $campaign->getKey())
                    ->exists();

                if (! $usedByAnotherCampaign) {
                    Storage::disk('local')->delete($attachment->storagePath());
                }
            }
        });
    }

    public function recipients()
    {
        return $this->hasMany(EmailCampaignRecipient::class);
    }

    public function attachments()
    {
        return $this->hasMany(EmailCampaignAttachment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
