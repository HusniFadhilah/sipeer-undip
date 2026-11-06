<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSenderAccount extends Model
{
    protected $fillable = ['label', 'from_address', 'from_name', 'host', 'port', 'encryption', 'username', 'password', 'is_active'];

    protected $hidden = ['password'];

    protected $casts = ['password' => 'encrypted', 'is_active' => 'boolean', 'port' => 'integer'];

    public function transportConfig(): array
    {
        return [
            'transport' => 'smtp',
            'scheme' => $this->encryption === 'smtps' ? 'smtps' : 'smtp',
            'host' => $this->host, 'port' => $this->port,
            'username' => $this->username, 'password' => $this->password,
            'require_tls' => true, 'timeout' => config('mail.mailers.smtp.timeout', 10),
        ];
    }
}
