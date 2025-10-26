<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\InvitationLog;
use App\Notifications\WhatsAppInvitation;

class InvitationController extends Controller
{
    /**
     * Genera y redirige al enlace de WhatsApp para un invitado específico.
     */
    public function sendWhatsAppInvitation(Guest $guest)
    {
        $event = $guest->event;
        $notification = new WhatsAppInvitation($event, $guest);
        $url = $notification->toWhatsApp();

        InvitationLog::create([
            'guest_id' => $guest->id,
            'event_id' => $guest->event_id,
            'channel' => 'whatsapp',
            'provider' => 'simulated',
            'status' => 'prepared',
            'status_code' => null,
            'external_id' => $url,
            'error_message' => null,
            'sent_at' => null,
        ]);

        return redirect()->away($url);
    }
}