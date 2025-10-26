@props([
  'type' => 'primary',
  'href' => null,
])

@php
  $base = 'inline-flex items-center gap-2 px-4 py-2 rounded-lg shadow-md transition focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2';
  $variants = [
    'primary' => 'bg-brand text-white hover:bg-brand-600 uppercase',
    'secondary' => 'border border-brand text-brand hover:bg-brand-50',
  ];
  $classes = $base.' '.($variants[$type] ?? $variants['primary']);
@endphp

@if($href)
  <a href="{{ $href }}" role="button" wire:loading.attr="aria-disabled" aria-disabled="false" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
  </a>
@else
  <button type="button" wire:loading.attr="disabled" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
  </button>
@endif