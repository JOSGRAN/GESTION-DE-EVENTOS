<div class="space-y-6">
  <x-ui.card>
    <div class="flex items-center gap-3 mb-4">
      <div class="flex items-center gap-2">
        <span class="w-7 h-7 inline-flex items-center justify-center rounded-full font-semibold text-white bg-brand">1</span>
        <span class="text-gray-700 font-medium">Elegir evento y plantilla</span>
      </div>
      <div class="flex-1 h-px bg-gray-200"></div>
      <div class="flex items-center gap-2 opacity-70">
        <span class="w-7 h-7 inline-flex items-center justify-center rounded-full font-semibold text-white {{ $step >= 2 ? 'bg-brand' : 'bg-gray-300' }}">2</span>
        <span class="text-gray-700 font-medium">Imagen</span>
      </div>
      <div class="flex-1 h-px bg-gray-200"></div>
      <div class="flex items-center gap-2 opacity-70">
        <span class="w-7 h-7 inline-flex items-center justify-center rounded-full font-semibold text-white {{ $step >= 3 ? 'bg-brand' : 'bg-gray-300' }}">3</span>
        <span class="text-gray-700 font-medium">Confirmación y envío</span>
      </div>
    </div>

    @if($step === 1)
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Evento</label>
          <select wire:model="selectedEventId" class="w-full rounded-md border-gray-300 focus:border-brand focus:ring-brand">
            @foreach($events as $ev)
              <option value="{{ $ev->id }}">{{ $ev->nombre_evento ?? $ev->name }} ({{ $ev->fecha ?? '' }})</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Plantilla de mensaje</label>
          <textarea wire:model.defer="messageTemplate" rows="6" class="w-full rounded-md border-gray-300 focus:border-brand focus:ring-brand" placeholder="Hola [guest_name], te invitamos a [event_name]..."></textarea>
          <p class="mt-2 text-xs text-gray-500">Placeholders soportados: <code>[guest_name]</code>, <code>[event_name]</code></p>
        </div>
      </div>
      <div class="mt-6 flex items-center gap-3">
        <x-ui.button type="secondary" wire:click="nextStep">Siguiente</x-ui.button>
      </div>
    @endif

    @if($step === 2)
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Imagen opcional</label>
          <input type="file" wire:model="image" class="w-full rounded-md border-gray-300 focus:border-brand focus:ring-brand" />
          <p class="mt-2 text-xs text-gray-500">Formatos comunes (JPG/PNG). Se adjuntará como vínculo.</p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Vista previa</label>
          @if($image)
            <img src="{{ $image->temporaryUrl() }}" alt="Imagen" class="rounded-md border border-gray-200 max-h-48 object-cover" />
          @else
            <div class="text-sm text-gray-500">No hay imagen seleccionada.</div>
          @endif
        </div>
      </div>
      <div class="mt-6 flex items-center gap-3">
        <x-ui.button type="secondary" wire:click="prevStep">Atrás</x-ui.button>
        <x-ui.button wire:click="nextStep">Siguiente</x-ui.button>
      </div>
    @endif

    @if($step === 3)
      <div class="space-y-4">
        <div class="text-gray-700">Se prepararán envíos de WhatsApp para invitados pendientes del evento seleccionado.</div>
        <div class="flex items-center gap-3">
          <x-ui.button type="secondary" wire:click="prevStep">Atrás</x-ui.button>
          <x-ui.button wire:click="handleMassSend">Preparar envíos</x-ui.button>
          <x-ui.button wire:click="sendAuto" color="primary">Enviar automáticamente</x-ui.button>
        </div>
        <p class="text-sm text-gray-500 mt-2">Para envío automático, configura el driver WhatsApp en <code>.env</code> y credenciales (Meta o Twilio).</p>
      </div>
    </div>
      @if(!empty($massLinks))
        <div class="mt-6">
          <h4 class="text-gray-800 font-semibold mb-2">Enlaces generados</h4>
          <ul class="space-y-2">
            @foreach($massLinks as $item)
              <li class="flex items-center justify-between bg-gray-50 rounded-md p-3">
                <span class="text-sm text-gray-700">{{ $item['guest'] }}</span>
                <a href="{{ $item['url'] }}" target="_blank" class="text-sm text-brand hover:underline">Abrir WhatsApp</a>
              </li>
            @endforeach
          </ul>
        </div>
      @endif
    @endif
  </x-ui.card>
</div>