<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Nuevo Invitado</h2></x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form method="POST" action="{{ route('guests.store') }}" class="space-y-4" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium">Nombre</label>
                        <input name="nombre" class="mt-1 w-full border rounded px-3 py-2" required />
                        @error('nombre')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium">Tipo de invitado</label>
                            <select name="tipo_invitado" class="mt-1 w-full border rounded px-3 py-2" required>
                                @foreach(['Familiar','Amigo','Otro'] as $tipo)
                                    <option value="{{ $tipo }}" @selected(old('tipo_invitado')==$tipo)>{{ $tipo }}</option>
                                @endforeach
                            </select>
                            @error('tipo_invitado')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Lado de la pareja</label>
                            <select name="lado_pareja" class="mt-1 w-full border rounded px-3 py-2" required>
                                @foreach(['Novio','Novia'] as $lado)
                                    <option value="{{ $lado }}" @selected(old('lado_pareja')==$lado)>{{ $lado }}</option>
                                @endforeach
                            </select>
                            @error('lado_pareja')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Parentesco (si es familiar)</label>
                            <input name="parentesco" value="{{ old('parentesco') }}" class="mt-1 w-full border rounded px-3 py-2" placeholder="Padre, Madre, Hermano, etc." />
                            @error('parentesco')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Teléfono (con código de país)</label>
                        <input id="telefono" name="telefono" value="{{ old('telefono', '+51') }}" class="mt-1 w-full border rounded px-3 py-2" required />
                        <p class="text-xs text-gray-500 mt-1">Formato requerido: +51 seguido de 9 dígitos.</p>
                        @error('telefono')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Email</label>
                        <input name="email" type="email" class="mt-1 w-full border rounded px-3 py-2" />
                        @error('email')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Evento</label>
                        <select name="event_id" class="mt-1 w-full border rounded px-3 py-2" required>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}">{{ $event->nombre_evento }} ({{ $event->fecha }})</option>
                            @endforeach
                        </select>
                        @error('event_id')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Fotografía para la invitación (JPEG/PNG, máx. 2MB)</label>
                        <input name="invitation_image" type="file" accept="image/jpeg,image/png" class="mt-1 w-full border rounded px-3 py-2" />
                        @error('invitation_image')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Mensaje personalizado</label>
                        <div class="space-y-2">
                            <div class="flex gap-2">
                                <button type="button" id="btnPlantilla" class="px-2 py-1 bg-gray-200 rounded">Insertar plantilla</button>
                                <span id="charCount" class="text-xs text-gray-500 ml-auto">0 caracteres</span>
                            </div>
                            <input id="mensaje" type="hidden" name="mensaje_personalizado" value="{{ old('mensaje_personalizado') }}">
                            <trix-editor input="mensaje" class="border rounded px-3 py-2"></trix-editor>
                        </div>
                        @error('mensaje_personalizado')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('guests.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancelar</a>
                        <button class="px-4 py-2 bg-indigo-600 text-white rounded">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/trix@2.0.0/dist/trix.css">
    <script src="https://unpkg.com/trix@2.0.0/dist/trix.umd.min.js"></script>
    <script>
        // Prefija +51 si el usuario borra el prefijo
        const tel = document.getElementById('telefono');
        tel.addEventListener('focus', () => {
            if (!tel.value) tel.value = '+51';
        });
        tel.addEventListener('input', () => {
            if (!tel.value.startsWith('+51')) {
                tel.value = '+51' + tel.value.replace(/[^\d]/g, '').slice(0,9);
            }
            const digits = tel.value.replace('+51','').replace(/\D/g,'');
            document.getElementById('charCount').textContent = `${digits.length} de 9 dígitos`;
        });
        // Inserta plantilla desde el evento seleccionado
        document.getElementById('btnPlantilla').addEventListener('click', () => {
            const select = document.querySelector('select[name=event_id]');
            const option = select.options[select.selectedIndex];
            const nombre = document.querySelector('input[name=nombre]').value || 'Invitado';
            const plantilla = `Hola <strong>${nombre}</strong><br>`+
                `¡Te invitamos!<br>`+
                `${option.text}`;
            const input = document.getElementById('mensaje');
            input.value = plantilla;
            const editor = document.querySelector('trix-editor');
            if (editor && editor.editor) {
                editor.editor.loadHTML(plantilla);
            }
        });
    </script>
</x-app-layout>