<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-white shadow rounded p-6">
            <h3 class="text-lg font-semibold text-gray-700">Regalos Pendientes</h3>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $pendientes }}</p>
        </div>
        <div class="bg-white shadow rounded p-6">
            <h3 class="text-lg font-semibold text-gray-700">Regalos Recibidos</h3>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $recibidos }}</p>
        </div>
    </div>

    <div class="bg-white shadow rounded p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Distribución por Categoría</h3>
            <div class="flex items-center gap-3">
                <label class="text-sm text-gray-600">Filtrar por categoría</label>
                <select wire:model="categoriaId" class="rounded-md border-gray-300 text-sm focus:border-brand focus:ring-brand">
                    <option value="">Todas</option>
                    @foreach($categories as $opt)
                        <option value="{{ $opt->id }}">{{ $opt->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="space-y-4">
            @foreach($categorias as $cat)
                <div>
                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                        <span>{{ $cat['nombre'] }} (Prioridad {{ $cat['prioridad'] }})</span>
                        <span>P: {{ $cat['pendientes'] }} · R: {{ $cat['recibidos'] }}</span>
                    </div>
                    @php
                        $total = max(1, $cat['total']);
                        $pPct = round(($cat['pendientes'] / $total) * 100);
                        $rPct = 100 - $pPct;
                    @endphp
                    <div class="w-full h-4 bg-gray-200 rounded overflow-hidden flex">
                        <div class="h-4 bg-amber-500" style="width: {{ $pPct }}%"></div>
                        <div class="h-4 bg-emerald-500" style="width: {{ $rPct }}%"></div>
                    </div>
                    <div class="mt-1 h-2 w-full bg-gray-200 rounded">
                        <x-ui.category-bar :name="$cat['nombre_normalizado']" :pct="$rPct" />
                    </div>
                    <div class="mt-1 text-xs text-gray-500">{{ $rPct }}% recibidos</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white shadow rounded p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Listado de Regalos</h3>
            <div class="text-sm text-gray-600">
                @if($categoriaId)
                    Mostrando categoría: <span class="font-medium">{{ optional($categories->firstWhere('id', $categoriaId))->nombre }}</span>
                @else
                    Mostrando: <span class="font-medium">Todas</span>
                @endif
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 mb-4">
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600">Estado:</span>
                <button wire:click="$set('estado', null)" class="inline-flex items-center px-3 py-1 rounded-full ring-1 text-sm {{ $estado === null ? 'bg-brand text-white ring-brand' : 'bg-white text-gray-700 ring-gray-300 hover:bg-gray-50' }}">Todos</button>
                <button wire:click="$set('estado', 'Pendiente')" class="inline-flex items-center px-3 py-1 rounded-full ring-1 text-sm {{ $estado === 'Pendiente' ? 'bg-amber-500 text-white ring-amber-500' : 'bg-white text-gray-700 ring-gray-300 hover:bg-gray-50' }}">Pendiente</button>
                <button wire:click="$set('estado', 'Recibido')" class="inline-flex items-center px-3 py-1 rounded-full ring-1 text-sm {{ $estado === 'Recibido' ? 'bg-emerald-500 text-white ring-emerald-500' : 'bg-white text-gray-700 ring-gray-300 hover:bg-gray-50' }}">Recibido</button>
            </div>
            <div class="flex items-center gap-2">
                <label class="text-sm text-gray-600">Ordenar:</label>
                <select wire:model="sortBy" class="rounded-md border-gray-300 text-sm focus:border-brand focus:ring-brand">
                    <option value="prioridad">Prioridad de categoría</option>
                    <option value="categoria">Nombre de categoría</option>
                    <option value="id">ID de regalo</option>
                </select>
                <select wire:model="sortDir" class="rounded-md border-gray-300 text-sm focus:border-brand focus:ring-brand">
                    <option value="asc">Asc</option>
                    <option value="desc">Desc</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto mb-4">
            <div class="flex flex-nowrap items-center gap-2 whitespace-nowrap">
                <span class="text-sm text-gray-600">Categorías:</span>
                <button wire:click="$set('categoriaId', null)" class="inline-flex items-center px-3 py-1 rounded-full ring-1 text-sm {{ $categoriaId === null ? 'bg-brand text-white ring-brand' : 'bg-white text-gray-700 ring-gray-300 hover:bg-gray-50' }}">Todas</button>
                @foreach($categories as $chip)
                    <button wire:click="$set('categoriaId', {{ $chip->id }})" class="inline-flex items-center px-3 py-1 rounded-full ring-1 text-sm {{ $categoriaId === $chip->id ? 'bg-brand text-white ring-brand' : 'bg-white text-gray-700 ring-gray-300 hover:bg-gray-50' }}">{{ $chip->nombre }}</button>
                @endforeach
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <tbody class="divide-y divide-gray-100">
                    @forelse($gifts as $gift)
                        <livewire:gift-row :gift="$gift" :wire:key="'gift-' . $gift->id" />
                    @empty
                        <tr>
                            <td class="px-3 py-4 text-gray-500">No hay regalos para esta selección.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div x-data="{ sortBy: @entangle('sortBy'), sortDir: @entangle('sortDir'), estado: @entangle('estado'), categoriaId: @entangle('categoriaId') }" x-init="(() => { const qs = new URLSearchParams(location.search); const hasQS = k => qs.has(k) && qs.get(k) !== ''; try { const s = JSON.parse(localStorage.getItem('giftsSort') || '{}'); const f = JSON.parse(localStorage.getItem('giftsFilter') || '{}'); if (!hasQS('sortBy') && s.sortBy) sortBy = s.sortBy; if (!hasQS('sortDir') && s.sortDir) sortDir = s.sortDir; if (!hasQS('estado') && (f.estado ?? '') !== '') estado = f.estado; if (!hasQS('categoriaId') && (f.categoriaId ?? '') !== '') categoriaId = Number(f.categoriaId); } catch (e) {} $watch('sortBy', v => { const s = JSON.parse(localStorage.getItem('giftsSort') || '{}'); s.sortBy = v; localStorage.setItem('giftsSort', JSON.stringify(s)); }); $watch('sortDir', v => { const s = JSON.parse(localStorage.getItem('giftsSort') || '{}'); s.sortDir = v; localStorage.setItem('giftsSort', JSON.stringify(s)); }); $watch('estado', v => { const f = JSON.parse(localStorage.getItem('giftsFilter') || '{}'); f.estado = v; localStorage.setItem('giftsFilter', JSON.stringify(f)); }); $watch('categoriaId', v => { const f = JSON.parse(localStorage.getItem('giftsFilter') || '{}'); f.categoriaId = v; localStorage.setItem('giftsFilter', JSON.stringify(f)); }); })()" class="hidden"></div>
    </div>
</div>
