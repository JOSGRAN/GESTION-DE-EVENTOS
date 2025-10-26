<x-ui.category-border as="tr" :name="$gift->category?->nombre_normalizado" class="bg-white">
  <td class="px-3 py-2 text-gray-800">
    <div class="font-medium">{{ $gift->nombre_regalo }}</div>
    @if($gift->descripcion)
      <div class="text-xs text-gray-600">{{ $gift->descripcion }}</div>
    @endif
  </td>
  <td class="px-3 py-2 text-gray-700">{{ $gift->category?->nombre }}</td>
  <td class="px-3 py-2">
    <x-ui.status-pill :status="$gift->estado" />
  </td>
  <td class="px-3 py-2">
    @if($gift->url_compra)
      <a href="{{ $gift->url_compra }}" target="_blank" class="text-brand hover:underline">Ver</a>
    @endif
  </td>
  <td class="px-3 py-2 text-right">
    <x-ui.button wire:click="toggleReceived">{{ $gift->estado === 'Recibido' ? 'Marcar Pendiente' : 'Marcar Recibido' }}</x-ui.button>
  </td>
</x-ui.category-border>