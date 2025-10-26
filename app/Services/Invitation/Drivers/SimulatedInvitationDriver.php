<?php

namespace App\Services\Invitation\Drivers;

use App\Models\Guest;
use App\Models\Event;
use App\Services\Invitation\InvitationDriverInterface;
use App\Services\Invitation\InvitationResult;
use Illuminate\Support\Facades\Log;

class SimulatedInvitationDriver implements InvitationDriverInterface
{
    public function send(Guest $guest, Event $event, string $message): InvitationResult
    {
        $externalId = 'SIM-'.uniqid();
        Log::info('[Invitation] Simulated send', [
            'channel' => 'simulated',
            'provider' => 'simulated',
            'guest_id' => $guest->id,
            'event_id' => $event->id,
            'external_id' => $externalId,
            'message_preview' => substr($message, 0, 120),
        ]);
        return InvitationResult::ok('simulated', 'simulated', $externalId, 200, ['preview' => substr($message, 0, 200)]);
    }
}