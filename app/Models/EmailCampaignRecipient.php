<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailCampaignRecipient extends Model
{
    protected $fillable = [
        'email_campaign_id',
        'sender_account_id',
        'peer_record_id',
        'peer_type',
        'recipient_name',
        'recipient_email',
        'email_language',
        'status',
        'error_message',
        'sent_at',
        'tracking_token',
        'opened_at',
        'responded_at',
        'response_value',
        'response_message',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'opened_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(EmailCampaign::class, 'email_campaign_id');
    }

    public function peerRecord()
    {
        return $this->belongsTo(PeerRecord::class);
    }
}
