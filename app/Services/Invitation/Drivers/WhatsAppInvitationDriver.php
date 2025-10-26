<?php

namespace App\Services\Invitation\Drivers;

use App\Models\Guest;
use App\Models\Event;
use App\Services\Invitation\InvitationDriverInterface;
use App\Services\Invitation\InvitationResult;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class WhatsAppInvitationDriver implements InvitationDriverInterface
{
    public function send(Guest $guest, Event $event, string $message): InvitationResult
    {
        $provider = config('services.invitations.whatsapp.provider', 'twilio');
        if (!$guest->telefono) {
            return InvitationResult::fail('whatsapp', $provider, 'Guest telefono is missing');
        }
        
        $imageUrl = null;
        if ($guest->invitation_image_path) {
            try {
                $imageUrl = url(Storage::url($guest->invitation_image_path));
            } catch (\Throwable $e) {
                Log::warning('[Invitation] Could not resolve image URL', ['path' => $guest->invitation_image_path, 'error' => $e->getMessage()]);
            }
        }

        $to = $this->normalizePeru($guest->telefono);

        try {
            if ($provider === 'meta' && (bool) config('services.invitations.whatsapp.meta.use_template', false)) {
                return $this->sendViaMetaTemplate($to, app(\App\Services\Template\TemplateService::class)->renderWhatsAppMetaComponents($guest, $event));
            }
            if ($provider === 'meta') {
                return $this->sendViaMeta($to, $message, $imageUrl);
            }
            return $this->sendViaTwilio($to, $message, $imageUrl);
        } catch (\Throwable $e) {
            Log::error('[Invitation] WhatsApp error', [
                'provider' => $provider,
                'to' => $to,
                'error' => $e->getMessage(),
            ]);
            return InvitationResult::fail('whatsapp', $provider, $e->getMessage());
        }
    }

    protected function sendViaTwilio(string $to, string $message, ?string $imageUrl = null): InvitationResult
    {
        $sid = config('services.invitations.whatsapp.twilio.account_sid');
        $token = config('services.invitations.whatsapp.twilio.auth_token');
        $from = config('services.invitations.whatsapp.twilio.from'); // e.g. whatsapp:+14155238886
        $url = "https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json";

        $payload = [
            'From' => $from,
            'To' => 'whatsapp:+'.$to,
            'Body' => $message,
        ];
        if ($imageUrl) {
            $payload['MediaUrl'] = $imageUrl;
        }

        $response = Http::withBasicAuth($sid, $token)
            ->asForm()
            ->post($url, $payload);

        $status = $response->status();
        $body = $response->json();

        if ($response->successful()) {
            Log::info('[Invitation] WhatsApp Twilio sent', ['to' => $to, 'sid' => $body['sid'] ?? null]);
            return InvitationResult::ok('whatsapp', 'twilio', $body['sid'] ?? null, $status, $body);
        }

        $error = $body['message'] ?? $response->body();
        Log::error('[Invitation] WhatsApp Twilio failed', ['to' => $to, 'status' => $status, 'error' => $error]);
        return InvitationResult::fail('whatsapp', 'twilio', $error, $status, $body);
    }

    protected function sendViaMeta(string $to, string $message, ?string $imageUrl = null): InvitationResult
    {
        $phoneNumberId = config('services.invitations.whatsapp.meta.phone_number_id');
        $accessToken = config('services.invitations.whatsapp.meta.access_token');

        // Early validation of Meta Cloud credentials
        $missing = [];
        if (empty($phoneNumberId)) { $missing[] = 'META_PHONE_NUMBER_ID'; }
        if (empty($accessToken)) { $missing[] = 'META_ACCESS_TOKEN'; }
        if (!empty($missing)) {
            $error = 'Meta WhatsApp Cloud credentials missing: '.implode(', ', $missing);
            Log::error('[Invitation] WhatsApp Meta missing credentials', ['to' => $to, 'error' => $error]);
            return InvitationResult::fail('whatsapp', 'meta', $error, 400);
        }

        $url = "https://graph.facebook.com/v20.0/{$phoneNumberId}/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
        ];

        if ($imageUrl) {
            $payload['type'] = 'image';
            $payload['image'] = [
                'link' => $imageUrl,
                'caption' => $message,
            ];
        } else {
            $payload['type'] = 'text';
            $payload['text'] = [
                'preview_url' => false,
                'body' => $message,
            ];
        }

        $response = Http::withToken($accessToken)->post($url, $payload);
        $status = $response->status();
        $body = $response->json();

        if ($response->successful()) {
            $externalId = $body['messages'][0]['id'] ?? null;
            Log::info('[Invitation] WhatsApp Meta sent', ['to' => $to, 'id' => $externalId]);
            return InvitationResult::ok('whatsapp', 'meta', $externalId, $status, $body);
        }

        $error = $body['error']['message'] ?? $response->body();
        Log::error('[Invitation] WhatsApp Meta failed', ['to' => $to, 'status' => $status, 'error' => $error]);
        return InvitationResult::fail('whatsapp', 'meta', $error, $status, $body);
    }

    protected function sendViaMetaTemplate(string $to, array $components): InvitationResult
    {
        $phoneNumberId = config('services.invitations.whatsapp.meta.phone_number_id');
        $accessToken = config('services.invitations.whatsapp.meta.access_token');
        $templateName = config('services.invitations.whatsapp.meta.template_name', 'event_invite');
        $templateLang = config('services.invitations.whatsapp.meta.template_lang', 'es');

        // Early validation of Meta Cloud credentials
        $missing = [];
        if (empty($phoneNumberId)) { $missing[] = 'META_PHONE_NUMBER_ID'; }
        if (empty($accessToken)) { $missing[] = 'META_ACCESS_TOKEN'; }
        if (!empty($missing)) {
            $error = 'Meta WhatsApp Cloud credentials missing: '.implode(', ', $missing);
            Log::error('[Invitation] WhatsApp Meta missing credentials', ['to' => $to, 'error' => $error]);
            return InvitationResult::fail('whatsapp', 'meta', $error, 400);
        }

        $url = "https://graph.facebook.com/v20.0/{$phoneNumberId}/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => ['code' => $templateLang],
                'components' => $components,
            ],
        ];

        $response = Http::withToken($accessToken)->post($url, $payload);
        $status = $response->status();
        $body = $response->json();

        if ($response->successful()) {
            $externalId = $body['messages'][0]['id'] ?? null;
            Log::info('[Invitation] WhatsApp Meta template sent', ['to' => $to, 'id' => $externalId]);
            return InvitationResult::ok('whatsapp', 'meta', $externalId, $status, $body);
        }

        $error = $body['error']['message'] ?? $response->body();
        Log::error('[Invitation] WhatsApp Meta template failed', ['to' => $to, 'status' => $status, 'error' => $error]);
        return InvitationResult::fail('whatsapp', 'meta', $error, $status, $body);
    }

    // --- Nuevo: normalización para Perú (51 + 9 dígitos) ---
    protected function normalizePeru(string $raw): string
    {
        $digits = preg_replace('/\D/', '', (string)$raw);
        if (str_starts_with($digits, '51')) {
            $national = substr($digits, 2);
        } else {
            $national = $digits;
        }
        $national = ltrim($national, '0');
        if (strlen($national) >= 9) {
            $national = substr($national, -9);
            return '51' . $national;
        }
        return $digits;
    }
}