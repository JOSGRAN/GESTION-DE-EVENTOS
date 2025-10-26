<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Evento</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded p-6">
                <h2 class="text-xl font-semibold mb-4">Editar Evento</h2>

                @if($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('events.update', $event) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre del evento</label>
                            <input type="text" name="nombre_evento" value="{{ old('nombre_evento', $event->nombre_evento) }}" class="mt-1 block w-full border rounded px-3 py-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Fecha</label>
                            <input type="date" name="fecha" value="{{ old('fecha', \Illuminate\Support\Carbon::parse($event->fecha)->format('Y-m-d')) }}" class="mt-1 block w-full border rounded px-3 py-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ubicación</label>
                            <input type="text" name="ubicacion" value="{{ old('ubicacion', $event->ubicacion) }}" class="mt-1 block w-full border rounded px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Mensaje base</label>
                            <textarea name="mensaje_base" rows="3" class="mt-1 block w-full border rounded px-3 py-2">{{ old('mensaje_base', $event->mensaje_base) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Imagen (ruta o URL)</label>
                            <input type="text" name="imagen_path" value="{{ old('imagen_path', $event->imagen_path) }}" class="mt-1 block w-full border rounded px-3 py-2">
                        </div>
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <a href="{{ route('events.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancelar</a>
                        <button class="px-4 py-2 bg-indigo-600 text-white rounded">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>