<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Nuevo Regalo</h2></x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="POST" action="{{ route('gifts.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium">Nombre del regalo</label>
                        <input name="nombre_regalo" class="mt-1 w-full border rounded px-3 py-2" required />
                        @error('nombre_regalo')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Descripción</label>
                        <textarea name="descripcion" class="mt-1 w-full border rounded px-3 py-2" rows="3"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium">URL de compra (opcional)</label>
                        <input name="url_compra" type="url" class="mt-1 w-full border rounded px-3 py-2" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Categoría</label>
                        <select name="categoria_id" class="mt-1 w-full border rounded px-3 py-2" required>
                            @foreach(\App\Models\Category::orderBy('prioridad')->get() as $category)
                                <option value="{{ $category->id }}">{{ $category->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('gifts.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancelar</a>
                        <button class="px-4 py-2 bg-indigo-600 text-white rounded">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>