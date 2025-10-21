<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    // Permite la asignación masiva de los campos
    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock'];
}

