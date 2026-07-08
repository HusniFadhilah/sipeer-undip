<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailCampaignAttachment extends Model
{
    protected $fillable = [
        'email_campaign_id',
        'original_filename',
        'stored_filename',
        'file_size',
        'mime_type',
        'uploaded_by',
    ];

    public function campaign()
    {
        return $this->belongsTo(EmailCampaign::class, 'email_campaign_id');
    }

    public function storagePath(): string
    {
        return 'email-attachments/' . $this->stored_filename;
    }
}
