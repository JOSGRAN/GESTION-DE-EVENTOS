@props(['status' => 'Pendiente'])

@php
  $normalized = strtolower($status ?? '');
  switch ($normalized) {
    case 'recibido':
      $classes = 'inline-flex items-center text-xs px-2 py-1 rounded bg-emerald-100 text-emerald-700';
      break;
    case 'esencial':
      $classes = 'inline-flex items-center text-xs px-2 py-1 rounded bg-blue-100 text-brand';
      break;
    default:
      $classes = 'inline-flex items-center text-xs px-2 py-1 rounded bg-gray-100 text-gray-600';
      break;
  }
@endphp

<span class="{{ $classes }}">{{ $status }}</span>