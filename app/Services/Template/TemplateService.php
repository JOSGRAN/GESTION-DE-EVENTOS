<?php

namespace App\Services\Template;

use App\Models\Guest;
use App\Models\Event;

class TemplateService
{
    public function renderWhatsAppText(Guest $guest, Event $event): string
    {
        $raw = $guest->mensaje_personalizado ?: ($event->mensaje_base ?: '¡Te invitamos a nuestro evento!');
        $base = $this->htmlToText($raw);
        $date = $event->fecha ? (new \DateTime($event->fecha))->format('d/m/Y') : '';
        $location = $event->ubicacion ?: '';
        $wishlist = url('/wishlist');
        $lines = array_filter([
            "Hola {$guest->nombre}",
            $base,
            $event->nombre_evento,
            $date ? "Fecha: {$date}" : null,
            $location ? "Ubicación: {$location}" : null,
            $wishlist ? "Wishlist: {$wishlist}" : null,
        ]);
        return implode("\n", $lines);
    }

    public function renderWhatsAppMetaComponents(Guest $guest, Event $event): array
    {
        $date = $event->fecha ? (new \DateTime($event->fecha))->format('d/m/Y') : '';
        $location = $event->ubicacion ?: '';
        $wishlist = url('/wishlist');
        $params = [
            ['type' => 'text', 'text' => $guest->nombre],
            ['type' => 'text', 'text' => $event->nombre_evento],
        ];
        if ($date) {
            $params[] = ['type' => 'text', 'text' => $date];
        }
        if ($location) {
            $params[] = ['type' => 'text', 'text' => $location];
        }
        if ($wishlist) {
            $params[] = ['type' => 'text', 'text' => $wishlist];
        }
        return [
            [
                'type' => 'body',
                'parameters' => $params,
            ],
        ];
    }

    public function renderEmailHtml(Guest $guest, Event $event): string
    {
        $viewName = 'templates.email.' . config('services.invitations.templates.email', 'default');
        if (function_exists('view') && view()->exists($viewName)) {
            return view($viewName, compact('guest','event'))->render();
        }
        $date = $event->fecha ? (new \DateTime($event->fecha))->format('d/m/Y') : '';
        $location = $event->ubicacion ?: '';
        $wishlist = url('/wishlist');
        return "<html><body>".
            "<h2>Invitación: ".$event->nombre_evento."</h2>".
            "<p>Hola ".$guest->nombre.",</p>".
            "<p>".($event->mensaje_base ?: '¡Te invitamos a nuestro evento!')."</p>".
            ($date ? "<p><strong>Fecha:</strong> {$date}</p>" : '') .
            ($location ? "<p><strong>Ubicación:</strong> ".$location."</p>" : '') .
            ($wishlist ? "<p><a href='".$wishlist."'>Ver Wishlist</a></p>" : '') .
            "</body></html>";
    }

    private function htmlToText(string $html): string
    {
        // Reemplazar saltos de línea HTML por \n
        $html = preg_replace('/<\/(p|div|li)>/i', "\n", $html);
        $html = preg_replace('/<br\s*\/?\s*>/i', "\n", $html);
        // Eliminar todas las etiquetas
        $text = strip_tags($html);
        // Decodificar entidades HTML
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // Normalizar espacios y múltiples saltos de línea
        $text = preg_replace("/\r/", '', $text);
        $text = preg_replace("/\n{3,}/", "\n\n", $text);
        $text = trim($text);
        return $text;
    }
}