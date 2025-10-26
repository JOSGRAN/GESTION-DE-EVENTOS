<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Deseos</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans bg-gray-100">
    <div class="max-w-4xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Lista de Deseos</h1>
        <form method="GET" class="mb-4 flex items-center gap-2">
            <label for="categoria_id" class="text-sm">Filtrar por categoría:</label>
            <select id="categoria_id" name="categoria_id" class="border rounded px-2 py-1">
                <option value="">Todas</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected($categoryId == $cat->id)>{{ $cat->nombre }}</option>
                @endforeach
            </select>
            <button class="px-3 py-1 bg-indigo-600 text-white rounded">Filtrar</button>
        </form>

        <div class="bg-white shadow rounded p-4">
            @if($gifts->isEmpty())
                <p class="text-gray-600">No hay regalos pendientes en esta categoría.</p>
            @else
                <ul class="divide-y">
                    @foreach($gifts as $gift)
                        <li class="py-3">
                            <h3 class="font-semibold">{{ $gift->nombre_regalo }}</h3>
                            @if($gift->descripcion)
                                <p class="text-gray-600">{{ $gift->descripcion }}</p>
                            @endif
                            <div class="mt-2 flex items-center gap-3 text-sm">
                                <span class="px-2 py-1 bg-gray-200 rounded">{{ $gift->category?->nombre }}</span>
                                @if($gift->url_compra)
                                    <a class="text-indigo-600 underline" href="{{ $gift->url_compra }}" target="_blank">Ver enlace</a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</body>
</html>