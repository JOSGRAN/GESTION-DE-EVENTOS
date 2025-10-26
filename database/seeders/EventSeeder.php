<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::firstOrCreate([
            'nombre_evento' => 'Mudanza a la nueva casa',
            'fecha' => now()->addDays(10)->toDateString(),
            'ubicacion' => 'Av. Los Cedros 123',
            'mensaje_base' => '¡Acompáñanos en este gran paso!'
        ]);

        Event::firstOrCreate([
            'nombre_evento' => 'Fiesta de inauguración',
            'fecha' => now()->addDays(20)->toDateString(),
            'ubicacion' => 'Casa nueva',
            'mensaje_base' => 'Celebremos juntos esta nueva etapa'
        ]);
    }
}