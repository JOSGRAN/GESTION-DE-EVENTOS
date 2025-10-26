<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Resumen del Hogar
        </h2>
    </x-slot>

    @php
        $guestsTotal = \App\Models\Guest::count();
        $sentCount = \App\Models\InvitationLog::where('status','sent')->count();
        $pendingInviteGuests = \App\Models\Guest::where(function($q){ $q->whereNull('estado_invitacion')->orWhere('estado_invitacion','Pendiente'); })->count();
        $sentPct = $guestsTotal ? round(($sentCount / $guestsTotal)*100) : 0;

        $essentialId = \App\Models\Category::where('nombre','Esencial')->value('id');
        $totalEssential = $essentialId ? \App\Models\Gift::where('categoria_id',$essentialId)->count() : 0;
        $receivedEssential = $essentialId ? \App\Models\Gift::where('categoria_id',$essentialId)->where('estado','Recibido')->count() : 0;
        $essentialPct = $totalEssential ? round(($receivedEssential / $totalEssential)*100) : 0;

        $totalGifts = \App\Models\Gift::count();
        $categories = \App\Models\Category::orderBy('prioridad')->withCount('gifts')->get();
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <x-ui.card>
                    <div class="text-gray-500">Total de Invitados</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $guestsTotal }}</div>
                </x-ui.card>

                <x-ui.card>
                    <div class="text-gray-500">Invitaciones</div>
                    <div class="mt-1 text-sm text-gray-700">Enviadas vs Faltantes</div>
                    <div class="mt-3 flex items-center justify-between">
                        <div class="text-2xl font-bold text-success">{{ $sentCount }}</div>
                        <div class="text-2xl font-bold text-gray-700">{{ $pendingInviteGuests }}</div>
                    </div>
                    <div class="mt-3 h-2 w-full bg-gray-200 rounded">
                        <div class="h-2 bg-brand rounded" style="width: {{ $sentPct }}%"></div>
                    </div>
                    <div class="mt-1 text-xs text-gray-500">{{ $sentPct }}% enviados</div>
                </x-ui.card>

                <x-ui.card>
                    <div class="text-gray-500">Regalos Esenciales recibidos</div>
                    <div class="mt-1 text-sm text-gray-700">Progreso sobre la lista "Esencial"</div>
                    <div class="mt-3 flex items-center gap-3">
                        <div class="text-2xl font-bold text-success">{{ $receivedEssential }}</div>
                        <div class="text-2xl font-bold text-gray-700">/ {{ $totalEssential }}</div>
                    </div>
                    <div class="mt-3 h-2 w-full bg-gray-200 rounded">
                        <div class="h-2 bg-success rounded" style="width: {{ $essentialPct }}%"></div>
                    </div>
                    <div class="mt-1 text-xs text-gray-500">{{ $essentialPct }}% recibidos</div>
                </x-ui.card>

                <x-ui.card>
                    <div class="text-gray-500">Distribución de Regalos</div>
                    <div class="mt-2 space-y-2">
                        @foreach($categories as $cat)
                            @php $pct = $totalGifts ? round(($cat->gifts_count / $totalGifts)*100) : 0; @endphp
                            <div>
                                <div class="flex items-center justify-between text-sm text-gray-700">
                                    <span>{{ $cat->nombre }}</span>
                                    <span>{{ $cat->gifts_count }}</span>
                                </div>
                                <div class="mt-1 h-2 w-full bg-gray-200 rounded">
                                    <x-ui.category-bar :name="$cat->nombre_normalizado" :pct="$pct" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm text-gray-600">Accesos rápidos (estado):</span>
                            <a href="{{ url('/gifts') }}?estado=Pendiente" class="inline-flex items-center px-3 py-1 rounded-full ring-1 text-sm bg-white text-gray-700 ring-gray-300 hover:bg-gray-50">Pendiente</a>
                            <a href="{{ url('/gifts') }}?estado=Recibido" class="inline-flex items-center px-3 py-1 rounded-full ring-1 text-sm bg-white text-gray-700 ring-gray-300 hover:bg-gray-50">Recibido</a>
                        </div>
                        <div class="overflow-x-auto">
                            <div class="flex flex-nowrap items-center gap-2 whitespace-nowrap">
                                <span class="text-sm text-gray-600">Accesos rápidos (categorías):</span>
                                @foreach($categories as $cat)
                                    <a href="{{ url('/gifts') }}?categoriaId={{ $cat->id }}" class="inline-flex items-center px-3 py-1 rounded-full ring-1 text-sm bg-white text-gray-700 ring-gray-300 hover:bg-gray-50">{{ $cat->nombre }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </x-ui.card>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <livewire:gifts-inventory-dashboard />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
