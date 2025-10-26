@props([
    'name' => null,
    'pct' => 0,
    'class' => '',
])

@php
    $norm = \Illuminate\Support\Str::of($name ?? '')->lower()->ascii()->value();
    $bgClass = match ($norm) {
        'esencial' => 'bg-brand',
        'necesario' => 'bg-cyan-500',
        'deseado' => 'bg-amber-500',
        'bajo interes' => 'bg-gray-400',
        default => 'bg-gray-400',
    };
@endphp

<div class="h-2 rounded {{ $bgClass }} {{ $class }}" style="width: {{ $pct }}%"></div>