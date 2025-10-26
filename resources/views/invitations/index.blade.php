<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Auditoría de Invitaciones
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-8 gap-4">
                <div class="p-4 bg-white rounded shadow">
                    <div class="text-gray-500">Total</div>
                    <div class="text-2xl font-bold">{{ $stats['total'] }}</div>
                </div>
                <div class="p-4 bg-white rounded shadow">
                    <div class="text-gray-500">Enviadas</div>
                    <div class="text-2xl font-bold text-emerald-700">{{ $stats['sent'] }}</div>
                </div>
                <div class="p-4 bg-white rounded shadow">
                    <div class="text-gray-500">Fallidas</div>
                    <div class="text-2xl font-bold text-red-700">{{ $stats['failed'] }}</div>
                </div>
                <div class="p-4 bg-white rounded shadow">
                    <div class="text-gray-500">En cola</div>
                    <div class="text-2xl font-bold text-amber-600">{{ $stats['queued'] }}</div>
                    @if($stats['queuedForEvent'] !== null && $selectedEvent)
                        <div class="text-sm text-gray-600">({{ $selectedEvent->nombre_evento }}): {{ $stats['queuedForEvent'] }}</div>
                    @endif
                </div>
                <div class="p-4 bg-white rounded shadow">
                    <div class="text-gray-500">Pendientes</div>
                    <div class="text-2xl font-bold text-gray-800">{{ $stats['pending'] }}</div>
                    @if($stats['pendingForEvent'] !== null && $selectedEvent)
                        <div class="text-sm text-gray-600">({{ $selectedEvent->nombre_evento }}): {{ $stats['pendingForEvent'] }}</div>
                    @endif
                </div>
                <div class="p-4 bg-white rounded shadow">
                    <div class="text-gray-500">Por Canal</div>
                    <div class="text-sm">@foreach($stats['byChannel'] as $ch => $c)<span class="mr-2">{{ $ch }}: {{ $c }}</span>@endforeach</div>
                </div>
                <div class="p-4 bg-white rounded shadow">
                    <div class="text-gray-500">Trabajos en cola</div>
                    <div class="text-2xl font-bold text-indigo-700">{{ $stats['jobsPending'] ?? '—' }}</div>
                </div>
                <div class="p-4 bg-white rounded shadow">
                    <div class="text-gray-500">En proceso</div>
                    <div class="text-2xl font-bold text-blue-700">{{ $stats['jobsInProgress'] ?? '—' }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 bg-white rounded shadow">
                    <div class="text-gray-500">Salud del Worker</div>
                    <div class="mt-1 flex items-center gap-2">
                        <span class="inline-flex items-center px-2 py-1 rounded text-sm {{ $workerHealth['active'] ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $workerHealth['active'] ? 'Activo' : 'Inactivo' }}
                        </span>
                        <span class="text-sm text-gray-600">Último proceso: {{ $workerHealth['last_processed_at'] ? \Carbon\Carbon::parse($workerHealth['last_processed_at'])->format('d/m/Y H:i') : '—' }}</span>
                    </div>
                    @if($workerHealth['has_queued'] && !$workerHealth['active'])
                        <div class="mt-2 text-sm text-amber-700">Hay trabajos en cola pero el worker parece inactivo.</div>
                    @endif
                </div>
                <div class="p-4 bg-white rounded shadow">
                    <div class="text-gray-500 mb-2">Errores recientes</div>
                    @if($recentFailures->isEmpty())
                        <div class="text-sm text-gray-600">Sin errores recientes.</div>
                    @else
                        <div class="overflow-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-3 py-2 text-left">Fecha</th>
                                        <th class="px-3 py-2 text-left">Invitado</th>
                                        <th class="px-3 py-2 text-left">Evento</th>
                                        <th class="px-3 py-2 text-left">Proveedor</th>
                                        <th class="px-3 py-2 text-left">Canal</th>
                                        <th class="px-3 py-2 text-left">Código</th>
                                        <th class="px-3 py-2 text-left">External ID</th>
                                        <th class="px-3 py-2 text-left">Error</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentFailures as $log)
                                    <tr class="border-b">
                                        <td class="px-3 py-2">{{ $log->created_at }}</td>
                                        <td class="px-3 py-2">{{ $log->guest?->nombre }}</td>
                                        <td class="px-3 py-2">{{ $log->event?->nombre_evento }}</td>
                                        <td class="px-3 py-2">{{ $log->provider }}</td>
                                        <td class="px-3 py-2">{{ $log->channel }}</td>
                                        <td class="px-3 py-2">{{ $log->status_code }}</td>
                                        <td class="px-3 py-2">{{ $log->external_id }}</td>
                                        <td class="px-3 py-2">{{ Str::limit($log->error_message, 80) }}</td>
                                        <td class="px-3 py-2">
                                            @if($log->status === 'failed')
                                            @can('retry-invitation')
                                            <form method="POST" action="{{ route('invitations.retry', $log) }}" onsubmit="return confirm('¿Reencolar esta invitación?')">
                                                @csrf
                                                <button class="px-2 py-1 bg-amber-600 text-white rounded">Reintentar</button>
                                            </form>
                                            @endcan
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-4">
                    <form method="GET" class="flex flex-wrap gap-2 items-end">
                        <div>
                            <label class="block text-sm">Evento</label>
                            <select name="event_id" class="border rounded px-2 py-1">
                                <option value="">Todos</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" @selected(request('event_id')==$event->id)>{{ $event->nombre_evento }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm">Proveedor</label>
                            <select name="provider" class="border rounded px-2 py-1">
                                <option value="">Todos</option>
                                <option value="twilio" @selected(request('provider')=='twilio')>Twilio</option>
                                <option value="meta" @selected(request('provider')=='meta')>Meta</option>
                                <option value="mailgun" @selected(request('provider')=='mailgun')>Mailgun</option>
                                <option value="sendgrid" @selected(request('provider')=='sendgrid')>SendGrid</option>
                                <option value="simulated" @selected(request('provider')=='simulated')>Simulado</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm">Canal</label>
                            <select name="channel" class="border rounded px-2 py-1">
                                <option value="">Todos</option>
                                <option value="whatsapp" @selected(request('channel')=='whatsapp')>WhatsApp</option>
                                <option value="email" @selected(request('channel')=='email')>Email</option>
                                <option value="simulated" @selected(request('channel')=='simulated')>Simulado</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm">Estado</label>
                            <select name="status" class="border rounded px-2 py-1">
                                <option value="">Todos</option>
                                <option value="sent" @selected(request('status')=='sent')>Enviada</option>
                                <option value="failed" @selected(request('status')=='failed')>Fallida</option>
                            </select>
                        </div>
                        <button class="px-4 py-2 bg-indigo-600 text-white rounded">Filtrar</button>
                    </form>

                    <div class="overflow-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-3 py-2 text-left">Fecha</th>
                                    <th class="px-3 py-2 text-left">Invitado</th>
                                    <th class="px-3 py-2 text-left">Evento</th>
                                    <th class="px-3 py-2 text-left">Canal</th>
                                    <th class="px-3 py-2 text-left">Proveedor</th>
                                    <th class="px-3 py-2 text-left">Estado</th>
                                    <th class="px-3 py-2 text-left">Código</th>
                                    <th class="px-3 py-2 text-left">External ID</th>
                                    <th class="px-3 py-2 text-left">Error</th>
                                    <th class="px-3 py-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                <tr class="border-b">
                                    <td class="px-3 py-2">{{ $log->created_at }}</td>
                                    <td class="px-3 py-2">{{ $log->guest?->nombre }}</td>
                                    <td class="px-3 py-2">{{ $log->event?->nombre_evento }}</td>
                                    <td class="px-3 py-2">{{ $log->channel }}</td>
                                    <td class="px-3 py-2">{{ $log->provider }}</td>
                                    <td class="px-3 py-2">{{ $log->status }}</td>
                                    <td class="px-3 py-2">{{ $log->status_code }}</td>
                                    <td class="px-3 py-2">{{ $log->external_id }}</td>
                                    <td class="px-3 py-2">{{ Str::limit($log->error_message, 80) }}</td>
                                    <td class="px-3 py-2">
                                        @if($log->status === 'failed')
                                        @can('retry-invitation')
                                        <form method="POST" action="{{ route('invitations.retry', $log) }}" onsubmit="return confirm('¿Reencolar esta invitación?')">
                                            @csrf
                                            <button class="px-2 py-1 bg-amber-600 text-white rounded">Reintentar</button>
                                        </form>
                                        @endcan
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">{{ $logs->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>