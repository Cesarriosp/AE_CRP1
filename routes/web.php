<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController; // <-- Importa el controlador aquí, fuera de cualquier función

// Ruta de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Rutas de productos
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('productos.show');

