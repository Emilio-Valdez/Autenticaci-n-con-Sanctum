<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
{
    // Autorizamos a que la petición pase (nuestro Controller ya tiene la Policy)
    public function authorize(): bool 
    {
        return true;
    }

    public function rules(): array 
    {
        return [
            'nombre' => 'required|string|min:3|max:100',
            'descripcion' => 'nullable|string|max:500',
            'precio' => 'required|numeric|min:0.01|max:99999',
            'stock' => 'required|integer|min:0',
            'categoria_id' => 'nullable|exists:categorias,id',
            'imagen' => 'nullable|image|mimes:jpg,png,webp|max:2048',
        ];
    }

    public function messages(): array 
    {
        return [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'precio.required' => 'Debes indicar un precio.',
            'precio.min' => 'El precio debe ser mayor a cero.',
            'precio.numeric' => 'El precio debe ser un número válido.',
            'stock.required' => 'El stock es obligatorio.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'imagen.mimes' => 'La imagen debe ser JPG, PNG o WEBP.',
            'imagen.max' => 'La imagen no puede superar 2 MB.',
        ];
    }
}