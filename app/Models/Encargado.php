<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Encargado extends Model
{
    use HasFactory;

    protected $fillable = [
        'run', 'nombre', 'apellido1', 'apellido2', 'direccion', 'telefono'
    ];

    public function bodegas() {
        return $this->belongsToMany(Bodega::class, 'bodega_encargado');
    }
}
