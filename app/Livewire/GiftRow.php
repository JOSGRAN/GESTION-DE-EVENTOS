<?php

namespace App\Livewire;

use App\Models\Gift;
use Livewire\Component;

class GiftRow extends Component
{
    public Gift $gift;

    public function mount(Gift $gift): void
    {
        $this->gift = $gift;
    }

    public function toggleReceived(): void
    {
        $this->gift->estado = $this->gift->estado === 'Recibido' ? 'Pendiente' : 'Recibido';
        $this->gift->save();
        $this->dispatch('notify', title: 'Actualizado', body: 'Estado del regalo actualizado.');
    }

    public function render()
    {
        return view('livewire.gift-row');
    }
}