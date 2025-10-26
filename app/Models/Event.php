<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'nombre_evento', 'fecha', 'ubicacion', 'mensaje_base', 'imagen_path'
    ];

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }
}
