<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto; // Importa el modelo aquí, fuera de la clase

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::all(); // Obtiene todos los productos
        return view('productos.index', compact('productos'));
    }

    public function show($id)
    {
        $producto = Producto::findOrFail($id); // Busca un producto por ID
        return view('productos.show', compact('producto'));
    }
}
