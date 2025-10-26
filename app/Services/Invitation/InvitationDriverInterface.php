<?php

namespace App\Services\Invitation;

use App\Models\Guest;
use App\Models\Event;

interface InvitationDriverInterface
{
    /**
     * Send an invitation through the configured channel/provider.
     */
    public function send(Guest $guest, Event $event, string $message): InvitationResult;
}