<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bodega extends Model
{
    use HasFactory;

    protected $fillable =
    [
        'codigo', 'nombre', 'direccion', 'dotacion', 'estado'
    ];

    public function encargados()
    {
        return $this->belongsToMany(Encargado::class, 'bodega_encargado');
    }
}
