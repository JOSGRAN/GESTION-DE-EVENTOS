<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'nombre', 'prioridad'
    ];

    // Normaliza el nombre a minúsculas y ASCII (ej.: "Bajo interés" -> "bajo interes")
    public function getNombreNormalizadoAttribute(): string
    {
        return Str::of($this->attributes['nombre'] ?? '')
            ->lower()
            ->ascii()
            ->replaceMatches('/\s+/', ' ')
            ->trim()
            ->value();
    }

    public function gifts()
    {
        return $this->hasMany(Gift::class, 'categoria_id');
    }
}
