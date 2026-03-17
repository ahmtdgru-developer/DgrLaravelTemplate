<?php

namespace App\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

class OutboundEmailLog extends Model
{
    protected $table = 'outbound_email_logs';

    protected $fillable = [
        'event_id',
        'template',
        'recipient_email',
        'status',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }
}
