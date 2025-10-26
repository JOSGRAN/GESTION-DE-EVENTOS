@props([
    'name' => null,
    'as' => 'div', // etiqueta HTML a renderizar (div, tr, li, etc.)
])

@php
    $norm = \Illuminate\Support\Str::of($name ?? '')->lower()->ascii()->value();
    $borderClass = match ($norm) {
        'esencial' => 'border-l-4 border-brand',
        'necesario' => 'border-l-4 border-cyan-500',
        'deseado' => 'border-l-4 border-amber-500',
        'bajo interes' => 'border-l-4 border-gray-400',
        default => 'border-l-4 border-gray-200',
    };
@endphp

<{{ $as }} {{ $attributes->merge(['class' => $borderClass]) }}>
    {{ $slot }}
</{{ $as }}>