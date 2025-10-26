<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = [
        'nombre', 'telefono', 'email', 'estado_invitacion', 'event_id', 'invitation_sent_at',
        'tipo_invitado', 'lado_pareja', 'parentesco', 'mensaje_personalizado', 'invitation_image_path'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
