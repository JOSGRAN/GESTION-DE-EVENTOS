<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guest;
use App\Models\Event;

class GuestSeeder extends Seeder
{
    public function run(): void
    {
        $event1 = Event::where('nombre_evento','Mudanza a la nueva casa')->first();
        $event2 = Event::where('nombre_evento','Fiesta de inauguración')->first();

        if (!$event1 || !$event2) {
            return; // Dependemos de EventSeeder
        }

        $guests = [
            ['nombre' => 'Juan Pérez', 'telefono' => '+51911111111', 'email' => 'juan.perez@example.com', 'event_id' => $event1->id],
            ['nombre' => 'María López', 'telefono' => '+51922222222', 'email' => 'maria.lopez@example.com', 'event_id' => $event1->id],
            ['nombre' => 'Carlos Díaz', 'telefono' => '+51933333333', 'email' => 'carlos.diaz@example.com', 'event_id' => $event2->id],
            ['nombre' => 'Ana Gómez', 'telefono' => '+51944444444', 'email' => 'ana.gomez@example.com', 'event_id' => $event2->id],
        ];

        foreach ($guests as $data) {
            Guest::firstOrCreate([
                'nombre' => $data['nombre'],
                'telefono' => $data['telefono'],
                'email' => $data['email'] ?? null,
                'event_id' => $data['event_id'],
            ]);
        }
    }
}