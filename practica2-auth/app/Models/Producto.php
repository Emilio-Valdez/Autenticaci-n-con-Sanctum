<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock', 'imagen', 'categoria_id'];

    // Un producto PERTENECE a una categoría
    public function categoria(): BelongsTo 
    {
        return $this->belongsTo(Categoria::class);
    }

    // 1. Busca coincidencias en el nombre o descripción [cite: 301-304]
    public function scopeBuscar($query, $termino) 
    {
        return $query->when($termino, function($q) use ($termino) {
            $q->where(function($q2) use ($termino) {
                $q2->where('nombre', 'LIKE', "%{$termino}%")
                   ->orWhere('descripcion', 'LIKE', "%{$termino}%");
            });
        });
    }

    // 2. Filtra por la categoría seleccionada [cite: 305-308]
    public function scopeDeCategoria($query, $categoriaId) 
    {
        return $query->when($categoriaId, function($q) use ($categoriaId) {
            $q->where('categoria_id', $categoriaId);
        });
    }

    // 3. Filtra por rango de precios [cite: 309-314]
    public function scopeRangoPrecio($query, $min, $max) 
    {
        return $query
            ->when($min, function($q) use ($min) { $q->where('precio', '>=', $min); })
            ->when($max, function($q) use ($max) { $q->where('precio', '<=', $max); });
    }
}