<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invitación: {{ $event->nombre_evento }}</title>
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, sans-serif; color: #111827; }
        .container { max-width: 640px; margin: 0 auto; padding: 16px; }
        .card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 24px; }
        h2 { margin-top: 0; color: #0f172a; }
        .muted { color: #6b7280; }
        .cta { display: inline-block; margin-top: 16px; background: #0ea5e9; color: white; padding: 10px 16px; border-radius: 6px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Invitación: {{ $event->nombre_evento }}</h2>
            <p>Hola {{ $guest->nombre }},</p>
            <p>{{ $event->mensaje_base ?? '¡Te invitamos a nuestro evento!' }}</p>
            @if($event->fecha)
                <p><strong>Fecha:</strong> {{ (new \DateTime($event->fecha))->format('d/m/Y') }}</p>
            @endif
            @if($event->ubicacion)
                <p><strong>Ubicación:</strong> {{ $event->ubicacion }}</p>
            @endif
            <p class="muted">Gracias por acompañarnos en este momento especial.</p>
            <a class="cta" href="{{ url('/wishlist') }}" target="_blank" rel="noopener">Ver Wishlist</a>
        </div>
    </div>
</body>
</html>