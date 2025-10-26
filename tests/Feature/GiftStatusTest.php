<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Category;
use App\Models\Gift;

class GiftStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_mark_gift_as_received(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $category = Category::create([
            'nombre' => 'Esencial',
            'prioridad' => 1,
        ]);

        $gift = Gift::create([
            'nombre_regalo' => 'Ollas',
            'categoria_id' => $category->id,
            'estado' => 'Pendiente',
        ]);

        $response = $this->post(route('gifts.mark_received', $gift));
        $response->assertSessionHas('status');

        $gift->refresh();
        $this->assertEquals('Recibido', $gift->estado);
    }
}