<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController; 
use App\Http\Controllers\CategoriaController;
use Illuminate\Support\Facades\Broadcast;


// RUTAS PÚBLICAS (Sin pulsera)

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Productos
Route::get('/productos', [ProductoController::class, 'index']);
Route::get('/productos/{producto}', [ProductoController::class, 'show']);

// Categorías
Route::apiResource('categorias', CategoriaController::class);
Route::get('categorias/{categoria}/productos', [CategoriaController::class, 'productos']);



// RUTAS PRIVADAS (Zona VIP / Usuarios Logueados)

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // MODIFICADO: Ahora apunta a nuestra función 'me' que calcula los permisos
    Route::get('/user', [AuthController::class, 'me']);

    // Crear un producto nuevo (Protegido internamente por Policy para Admin/Editor)
    Route::post('/productos', [ProductoController::class, 'store']);

    // NUEVO: Eliminar un producto (Protegido internamente por Policy SOLO para Admin)
    Route::delete('/productos/{producto}', [ProductoController::class, 'destroy']);

    Route::apiResource('pedidos', App\Http\Controllers\PedidoController::class)->only(['store', 'show']);
    
    // Autorizar WebSockets usando Sanctum
    Broadcast::routes(['middleware' => ['auth:sanctum']]);

});