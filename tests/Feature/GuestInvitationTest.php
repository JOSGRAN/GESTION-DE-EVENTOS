<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Event;
use App\Models\Guest;

class GuestInvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_send_invitation_updates_status_and_timestamp(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $event = Event::create([
            'nombre_evento' => 'Mudanza',
            'fecha' => now()->addDay(),
            'ubicacion' => 'Casa nueva',
            'mensaje_base' => '¡Acompáñanos en la mudanza!',
        ]);

        $guest = Guest::create([
            'nombre' => 'Juan',
            'telefono' => '+51999999999',
            'email' => 'juan@example.com',
            'event_id' => $event->id,
        ]);

        $response = $this->post(route('guests.send', $guest));
        $response->assertSessionHas('status');

        $guest->refresh();
        $this->assertEquals('Enviada', $guest->estado_invitacion);
        $this->assertNotNull($guest->invitation_sent_at);
    }
}