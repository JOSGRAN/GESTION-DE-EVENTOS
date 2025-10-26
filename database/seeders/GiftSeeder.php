<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gift;
use App\Models\Category;

class GiftSeeder extends Seeder
{
    public function run(): void
    {
        $catEsencial = Category::where('nombre','Esencial')->first();
        $catNecesario = Category::where('nombre','Necesario')->first();
        $catDeseado = Category::where('nombre','Deseado')->first();
        $catBajo = Category::where('nombre','Bajo Interés')->first();

        if (!$catEsencial || !$catNecesario || !$catDeseado || !$catBajo) {
            return; // Dependemos de CategorySeeder
        }

        $gifts = [
            ['nombre_regalo' => 'Juego de ollas', 'descripcion' => 'Set de acero inoxidable', 'url_compra' => 'https://ejemplo.com/ollas', 'categoria_id' => $catEsencial->id, 'estado' => 'Pendiente'],
            ['nombre_regalo' => 'Toallas de baño', 'descripcion' => 'Paquete de 6', 'url_compra' => null, 'categoria_id' => $catNecesario->id, 'estado' => 'Pendiente'],
            ['nombre_regalo' => 'Lámpara de pie', 'descripcion' => 'Estilo moderno', 'url_compra' => 'https://ejemplo.com/lampara', 'categoria_id' => $catDeseado->id, 'estado' => 'Pendiente'],
            ['nombre_regalo' => 'Cuadro decorativo', 'descripcion' => 'Arte abstracto', 'url_compra' => null, 'categoria_id' => $catBajo->id, 'estado' => 'Pendiente'],
        ];

        foreach ($gifts as $data) {
            Gift::firstOrCreate([
                'nombre_regalo' => $data['nombre_regalo'],
                'descripcion' => $data['descripcion'] ?? null,
                'url_compra' => $data['url_compra'] ?? null,
                'categoria_id' => $data['categoria_id'],
                'estado' => $data['estado'],
            ]);
        }
    }
}