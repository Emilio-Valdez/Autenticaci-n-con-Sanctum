<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    // Aquí le decimos a Laravel exactamente qué campos tiene permitido rellenar
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagen' // ¡Súper importante para que nos deje guardar la foto!
    ];
}