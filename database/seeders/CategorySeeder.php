<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nombre' => 'Esencial', 'prioridad' => 1],
            ['nombre' => 'Necesario', 'prioridad' => 2],
            ['nombre' => 'Deseado', 'prioridad' => 3],
            ['nombre' => 'Bajo Interés', 'prioridad' => 4],
        ];

        foreach ($categories as $data) {
            Category::firstOrCreate(['nombre' => $data['nombre']], ['prioridad' => $data['prioridad']]);
        }
    }
}
