<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Regalos</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex justify-between">
                <a href="{{ route('gifts.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Nuevo Regalo</a>
                <a href="{{ route('wishlist') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 rounded">Ver lista pública</a>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if(session('status'))
                        <div class="mb-4 p-3 bg-emerald-100 text-emerald-800 rounded">{{ session('status') }}</div>
                    @endif
                    <div class="overflow-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-3 py-2 text-left">Regalo</th>
                                    <th class="px-3 py-2 text-left">Categoría</th>
                                    <th class="px-3 py-2 text-left">Estado</th>
                                    <th class="px-3 py-2 text-left">Enlace</th>
                                    <th class="px-3 py-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($gifts as $gift)
                                    <tr class="border-b">
                                        <td class="px-3 py-2">{{ $gift->nombre_regalo }}</td>
                                        <td class="px-3 py-2">{{ $gift->category?->nombre }}</td>
                                        <td class="px-3 py-2">{{ $gift->estado }}</td>
                                        <td class="px-3 py-2">
                                            @if($gift->url_compra)
                                                <a class="text-indigo-600 underline" href="{{ $gift->url_compra }}" target="_blank">Comprar</a>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="px-3 py-2 flex gap-2">
                                            <a href="{{ route('gifts.edit',$gift) }}" class="px-2 py-1 bg-indigo-500 text-white rounded">Editar</a>
                                            <form method="POST" action="{{ route('gifts.destroy',$gift) }}" onsubmit="return confirm('¿Eliminar regalo?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="px-2 py-1 bg-red-600 text-white rounded">Eliminar</button>
                                            </form>
                                            @if($gift->estado !== 'Recibido')
                                                <form method="POST" action="{{ route('gifts.mark_received',$gift) }}">
                                                    @csrf
                                                    <button class="px-2 py-1 bg-emerald-600 text-white rounded">Marcar recibido</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">{{ $gifts->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>