<?php

namespace App\Services\Invitation;

use App\Models\Event;
use App\Models\Guest;
use App\Models\InvitationLog;
use App\Services\Invitation\Drivers\EmailInvitationDriver;
use App\Services\Invitation\Drivers\SimulatedInvitationDriver;
use App\Services\Invitation\Drivers\WhatsAppInvitationDriver;
use Illuminate\Support\Facades\Log;

class InvitationService
{
    public function sendToGuest(Guest $guest): InvitationResult
    {
        $event = $guest->event; // assuming relation exists
        if (!$event) {
            return InvitationResult::fail('simulated', 'simulated', 'Guest has no associated event');
        }

        // Build message
        $message = $this->buildMessage($guest, $event);

        $driverKey = config('services.invitations.driver', 'simulated');
        $driver = $this->resolveDriver($driverKey);

        $result = $driver->send($guest, $event, $message);

        // persist audit log
        try {
            InvitationLog::create([
                'guest_id' => $guest->id,
                'event_id' => $event->id,
                'channel' => $result->channel,
                'provider' => $result->provider,
                'status' => $result->success ? 'sent' : 'failed',
                'status_code' => $result->statusCode,
                'external_id' => $result->externalId,
                'error_message' => $result->error,
                'sent_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error('[Invitation] Failed to persist audit log', ['error' => $e->getMessage()]);
        }

        // unify logging
        if ($result->success) {
            Log::info('[Invitation] Delivered', [
                'driver' => $driverKey,
                'channel' => $result->channel,
                'provider' => $result->provider,
                'guest_id' => $guest->id,
                'event_id' => $event->id,
                'external_id' => $result->externalId,
                'status' => $result->statusCode,
            ]);
        } else {
            Log::error('[Invitation] Failed', [
                'driver' => $driverKey,
                'channel' => $result->channel,
                'provider' => $result->provider,
                'guest_id' => $guest->id,
                'event_id' => $event->id,
                'error' => $result->error,
                'status' => $result->statusCode,
            ]);
        }

        return $result;
    }

    protected function resolveDriver(string $driverKey): InvitationDriverInterface
    {
        return match ($driverKey) {
            'whatsapp' => new WhatsAppInvitationDriver(),
            'email' => new EmailInvitationDriver(),
            default => new SimulatedInvitationDriver(),
        };
    }

    protected function buildMessage(Guest $guest, Event $event): string
    {
        // Delegate to TemplateService for consistent formatting across channels
        return app(\App\Services\Template\TemplateService::class)->renderWhatsAppText($guest, $event);
    }
}