Hola {{ $guest->nombre }}

{{ $event->mensaje_base ?? '¡Te invitamos a nuestro evento!' }}
{{ $event->nombre_evento }}

@if($event->fecha)
Fecha: {{ (new \DateTime($event->fecha))->format('d/m/Y') }}
@endif
@if($event->ubicacion)
Ubicación: {{ $event->ubicacion }}
@endif

Wishlist: {{ url('/wishlist') }}