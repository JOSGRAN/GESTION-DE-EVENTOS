<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Invitados
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex justify-between">
                <a href="{{ route('guests.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Nuevo Invitado</a>
                <form method="POST" action="{{ route('guests.send_all') }}" class="flex gap-2">
                    @csrf
                    <select name="event_id" class="border rounded px-2 py-1">
                        @foreach(\App\Models\Event::orderBy('fecha','desc')->get() as $event)
                            <option value="{{ $event->id }}">{{ $event->nombre_evento }} ({{ $event->fecha }})</option>
                        @endforeach
                    </select>
                    <button class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">Enviar a todos</button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-4">
                    @if(session('status'))
                        <div class="mb-4 p-3 bg-emerald-100 text-emerald-800 rounded">{{ session('status') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
                    @endif

                    <div class="flex items-center gap-4">
                        <div class="flex gap-2 text-sm">
                            <span class="px-2 py-1 bg-gray-100 rounded">Familiares Novio: <strong>{{ $counts['novio_familiares'] }}</strong></span>
                            <span class="px-2 py-1 bg-gray-100 rounded">Familiares Novia: <strong>{{ $counts['novia_familiares'] }}</strong></span>
                        </div>
                        <form method="GET" action="{{ route('guests.index') }}" class="flex items-center gap-2 ml-auto">
                            <select name="lado_pareja" class="border rounded px-2 py-1">
                                <option value="">Todos</option>
                                <option value="Novio" @selected(request('lado_pareja')==='Novio')>Novio</option>
                                <option value="Novia" @selected(request('lado_pareja')==='Novia')>Novia</option>
                            </select>
                            <select name="tipo_invitado" class="border rounded px-2 py-1">
                                <option value="">Todos</option>
                                @foreach(['Familiar','Amigo','Otro'] as $tipo)
                                    <option value="{{ $tipo }}" @selected(request('tipo_invitado')===$tipo)>{{ $tipo }}</option>
                                @endforeach
                            </select>
                            <button class="px-3 py-1 bg-gray-200 rounded">Filtrar</button>
                        </form>
                    </div>

                    <div class="overflow-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-3 py-2 text-left">Nombre</th>
                                    <th class="px-3 py-2 text-left">Teléfono</th>
                                    <th class="px-3 py-2 text-left">Email</th>
                                    <th class="px-3 py-2 text-left">Evento</th>
                                    <th class="px-3 py-2 text-left">Tipo</th>
                                    <th class="px-3 py-2 text-left">Lado</th>
                                    <th class="px-3 py-2 text-left">Estado</th>
                                    <th class="px-3 py-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($guests as $guest)
                                <tr class="border-b">
                                    <td class="px-3 py-2">{{ $guest->nombre }}</td>
                                    <td class="px-3 py-2">{{ $guest->telefono }}</td>
                                    <td class="px-3 py-2">{{ $guest->email }}</td>
                                    <td class="px-3 py-2">{{ $guest->event?->nombre_evento }}</td>
                                    <td class="px-3 py-2">{{ $guest->tipo_invitado }}</td>
                                    <td class="px-3 py-2">{{ $guest->lado_pareja }}</td>
                                    <td class="px-3 py-2">{{ $guest->estado_invitacion }}</td>
                                    <td class="px-3 py-2 flex gap-2">
                                        <a href="{{ route('guests.edit',$guest) }}" class="px-2 py-1 bg-indigo-500 text-white rounded">Editar</a>
                                        <form method="POST" action="{{ route('guests.destroy',$guest) }}" onsubmit="return confirm('¿Eliminar invitado?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-2 py-1 bg-red-600 text-white rounded">Eliminar</button>
                                        </form>

                                        @if($guest->telefono)
                                            @php
                                                $digits = preg_replace('/\D/','', (string)($guest->telefono ?? ''));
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
                                                    $phone = $digits;
                                                }
                                                $msg = app(\App\Services\Template\TemplateService::class)->renderWhatsAppText($guest, $guest->event);
                                                if ($guest->invitation_image_path) {
                                                    $msg .= "\n" . url(Storage::url($guest->invitation_image_path));
                                                }
                                                $wa = "https://wa.me/{$phone}?text=" . urlencode($msg);
                                            @endphp
                                            <a href="{{ $wa }}" target="_blank" class="px-2 py-1 bg-green-700 text-white rounded">Enviar por mi WhatsApp</a>
                                        @endif

                                        <form method="POST" action="{{ route('guests.send',$guest) }}">
                                            @csrf
                                            <button class="px-2 py-1 bg-emerald-600 text-white rounded">Enviar Invitación</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">{{ $guests->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>