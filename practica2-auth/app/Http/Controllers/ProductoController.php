<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Resources\ProductoResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\StoreProductoRequest; // <-- Importamos nuestro nuevo escudo de validación

class ProductoController extends Controller
{
    use AuthorizesRequests; // Nos asegura que el método authorize() funcione sin problemas

    public function index(Request $request) 
    {
        $productos = Producto::with('categoria')
            ->buscar($request->busqueda)
            ->deCategoria($request->categoria_id)
            ->rangoPrecio($request->precio_min, $request->precio_max)
            ->orderBy($request->get('orden', 'nombre'), $request->get('dir', 'asc'))
            ->paginate($request->get('por_pagina', 15)); 

        return ProductoResource::collection($productos);
    }

    // MAGIA AQUÍ: Inyectamos StoreProductoRequest en lugar del Request normal
    public function store(StoreProductoRequest $request)
    {
        // 🛡️ EL CADENERO: Verifica la Policy antes de dejarte crear un producto
        $this->authorize('create', Producto::class);

        // ¡Adiós a las validaciones kilométricas aquí! 
        // StoreProductoRequest ya bloqueó automáticamente la petición si le faltaban datos o estaban mal.

        $data = $request->except('imagen');

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto = Producto::create($data);
        return new ProductoResource($producto);
    }

    public function show(Producto $producto)
    {
        return new ProductoResource($producto);
    }

    // MÉTODO DESTROY: Para eliminar productos
    public function destroy(Producto $producto)
    {
        // 🛡️ EL CADENERO: Verifica que tengas rol de 'admin' antes de borrar
        $this->authorize('delete', $producto);
        
        $producto->delete();
        
        // Retorna un código 204 (Sin contenido), la forma más óptima y profesional de confirmar un borrado 
        return response()->noContent();
    }
}