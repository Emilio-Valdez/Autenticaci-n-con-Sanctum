<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Resources\ProductoResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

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

    public function store(Request $request)
    {
        // EL CADENERO: Verifica la Policy antes de dejarte crear un producto [cite: 466]
        $this->authorize('create', Producto::class);

        $request->validate([
            'nombre' => 'required|string',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric',
            'stock' => 'required|integer',
            'categoria_id' => 'nullable|exists:categorias,id', // Optimización de seguridad
            'imagen' => 'nullable|image|mimes:jpg,png,webp|max:2048',
        ]);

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

    // NUEVO MÉTODO DESTROY: Para eliminar productos [cite: 468-472]
    public function destroy(Producto $producto)
    {
        // EL CADENERO: Verifica que tengas rol de 'admin' antes de borrar [cite: 469]
        $this->authorize('delete', $producto);
        
        $producto->delete();
        
        // Retorna un código 204 (Sin contenido), la forma más óptima y profesional de confirmar un borrado 
        return response()->noContent();
    }
}