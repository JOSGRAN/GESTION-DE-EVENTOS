<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationLog extends Model
{
    protected $fillable = [
        'guest_id', 'event_id', 'channel', 'provider', 'status', 'status_code', 'external_id', 'error_message', 'sent_at'
    ];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}