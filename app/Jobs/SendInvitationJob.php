<?php

namespace App\Jobs;

use App\Models\Guest;
use App\Services\Invitation\InvitationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class SendInvitationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * Backoff (retry delay) in seconds per attempt.
     */
    public $backoff = [60, 300, 900]; // 1m, 5m, 15m

    public function __construct(public int $guestId)
    {
        //
    }

    public function handle(InvitationService $service): void
    {
        $guest = Guest::with('event')->find($this->guestId);
        if (!$guest || !$guest->event) {
            Log::warning('[InvitationJob] Guest or event missing', ['guest_id' => $this->guestId]);
            // Heartbeat even if we couldn't process fully
            Cache::put('worker:last_job_processed_at', now(), 3600);
            return;
        }

        $result = $service->sendToGuest($guest);

        if ($result->success) {
            $guest->estado_invitacion = 'Enviada';
            $guest->invitation_sent_at = now();
        } else {
            $guest->estado_invitacion = 'Fallida';
        }

        try {
            $guest->save();
        } catch (\Throwable $e) {
            Log::error('[InvitationJob] Failed to update guest status', ['guest_id' => $guest->id, 'error' => $e->getMessage()]);
        }

        // Update heartbeat and counters
        Cache::put('worker:last_job_processed_at', now(), 3600);
        Cache::increment('worker:processed_count');
    }
}