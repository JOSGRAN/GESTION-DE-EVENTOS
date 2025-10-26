<?php

namespace App\Notifications;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WhatsAppInvitation extends Notification
{
    use Queueable;

    public function __construct(
        public Event $event,
        public Guest $guest,
        public ?string $imageUrl = null,
        public ?string $messageTemplate = null,
    ) {}

    /**
     * Construye el enlace de WhatsApp con el mensaje personalizado.
     */
    public function toWhatsApp(): string
    {
        $name = $this->guest->nombre ?? 'invitado';
        $eventName = $this->event->nombre_evento ?? ($this->event->name ?? 'nuestro evento');
        $base = $this->messageTemplate ?? ($this->event->mensaje_base ?? 'Hola [guest_name], te invitamos a [event_name]!');

        $message = str_replace(['[guest_name]', '[event_name]'], [$name, $eventName], $base);

        if ($this->imageUrl) {
            $message .= "\n" . $this->imageUrl;
        }

        // Normalizar a formato Perú: 51 + 9 dígitos
        $digits = preg_replace('/\D/', '', (string)($this->guest->telefono ?? ''));
        if (str_starts_with($digits, '51')) {
            $national = substr($digits, 2);
        } else {
            $national = $digits;
        }
        $national = ltrim($national, '0');
        if (strlen($national) >= 9) {
            $national = substr($national, -9);
            $phone = '51' . $national;
        } else {
            // Fallback: usar lo que haya, aunque sea inválido, para no romper el flujo
            $phone = $digits;
        }

        $encoded = urlencode($message);
        return "https://wa.me/{$phone}?text={$encoded}";
    }
}