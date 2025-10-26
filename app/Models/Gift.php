<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gift extends Model
{
    protected $fillable = [
        'nombre_regalo', 'descripcion', 'url_compra', 'categoria_id', 'estado'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'categoria_id');
    }
}
