<?php

namespace App\Services\Invitation\Drivers;

use App\Models\Guest;
use App\Models\Event;
use App\Services\Invitation\InvitationDriverInterface;
use App\Services\Invitation\InvitationResult;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmailInvitationDriver implements InvitationDriverInterface
{
    public function send(Guest $guest, Event $event, string $message): InvitationResult
    {
        $provider = config('services.invitations.email.provider', 'mailgun');
        $useHtml = (bool) config('services.invitations.email.use_html', false);
        if (!$guest->email) {
            return InvitationResult::fail('email', $provider, 'Guest email is missing');
        }
        try {
            if ($provider === 'sendgrid') {
                return $this->sendViaSendGrid($guest->email, $guest->nombre, $event->nombre_evento, $message, $useHtml ? app(\App\Services\Template\TemplateService::class)->renderEmailHtml($guest, $event) : null);
            }
            return $this->sendViaMailgun($guest->email, $guest->nombre, $event->nombre_evento, $message, $useHtml ? app(\App\Services\Template\TemplateService::class)->renderEmailHtml($guest, $event) : null);
        } catch (\Throwable $e) {
            Log::error('[Invitation] Email error', [
                'provider' => $provider,
                'to' => $guest->email,
                'error' => $e->getMessage(),
            ]);
            return InvitationResult::fail('email', $provider, $e->getMessage());
        }
    }

    protected function sendViaMailgun(string $to, string $toName, string $eventName, string $message, ?string $html = null): InvitationResult
    {
        $domain = config('services.invitations.email.mailgun.domain');
        $apiKey = config('services.invitations.email.mailgun.api_key');
        $from = config('services.invitations.email.mailgun.from');
        $fromName = config('services.invitations.email.mailgun.from_name');
        $url = "https://api.mailgun.net/v3/{$domain}/messages";

        $payload = [
            'from' => $fromName ? ($fromName . " <{$from}>") : $from,
            'to' => $toName ? ($toName . " <{$to}>") : $to,
            'subject' => "Invitación: {$eventName}",
        ];
        if ($html) {
            $payload['html'] = $html;
        } else {
            $payload['text'] = $message;
        }

        $response = Http::asForm()
            ->withBasicAuth('api', $apiKey)
            ->post($url, $payload);

        $status = $response->status();
        $body = $response->json();
        if ($response->successful()) {
            Log::info('[Invitation] Mailgun sent', ['to' => $to, 'id' => $body['id'] ?? null]);
            return InvitationResult::ok('email', 'mailgun', $body['id'] ?? null, $status, $body);
        }
        $error = $body['message'] ?? $response->body();
        Log::error('[Invitation] Mailgun failed', ['to' => $to, 'status' => $status, 'error' => $error]);
        return InvitationResult::fail('email', 'mailgun', $error, $status, $body);
    }

    protected function sendViaSendGrid(string $to, string $toName, string $eventName, string $message, ?string $html = null): InvitationResult
    {
        $apiKey = config('services.invitations.email.sendgrid.api_key');
        $from = config('services.invitations.email.sendgrid.from');
        $fromName = config('services.invitations.email.sendgrid.from_name');
        $url = 'https://api.sendgrid.com/v3/mail/send';

        $contentType = $html ? 'text/html' : 'text/plain';
        $contentValue = $html ?: $message;

        $payload = [
            'personalizations' => [[
                'to' => [[ 'email' => $to, 'name' => $toName ]],
            ]],
            'from' => [ 'email' => $from, 'name' => $fromName ],
            'subject' => "Invitación: {$eventName}",
            'content' => [[ 'type' => $contentType, 'value' => $contentValue ]],
        ];

        $response = Http::withToken($apiKey)->post($url, $payload);
        $status = $response->status();

        if ($status === 202) {
            Log::info('[Invitation] SendGrid accepted', ['to' => $to]);
            return InvitationResult::ok('email', 'sendgrid', null, $status, ['accepted' => true]);
        }
        $error = $response->body();
        Log::error('[Invitation] SendGrid failed', ['to' => $to, 'status' => $status, 'error' => $error]);
        return InvitationResult::fail('email', 'sendgrid', $error, $status);
    }
}