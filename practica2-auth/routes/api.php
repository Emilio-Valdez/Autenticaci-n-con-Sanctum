<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController; 
use App\Http\Controllers\CategoriaController; // <-- Importamos el nuevo controlador

// 
// RUTAS PÚBLICAS (Sin pulsera)
// 
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Productos
Route::get('/productos', [ProductoController::class, 'index']);
Route::get('/productos/{producto}', [ProductoController::class, 'show']);

// Categorías (Agregado para la Práctica 06)
Route::apiResource('categorias', CategoriaController::class);
Route::get('categorias/{categoria}/productos', [CategoriaController::class, 'productos']);


// 
// RUTAS PRIVADAS (Zona Admin)
// 
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Guardar un producto nuevo (Con foto)
    Route::post('/productos', [ProductoController::class, 'store']);
});