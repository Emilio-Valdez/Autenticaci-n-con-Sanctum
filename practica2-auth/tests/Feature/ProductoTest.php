<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Producto;
use App\Models\Categoria;

class ProductoTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin()
    {
        $admin = User::factory()->create(['rol' => 'admin']);
        return $this->actingAs($admin, 'sanctum');
    }

    public function test_puede_listar_productos(): void
    {
        // Creamos una categoría para que el factory de productos no falle
        $categoria = Categoria::create(['nombre' => 'Test', 'slug' => 'test']);
        Producto::factory(5)->create(['categoria_id' => $categoria->id]);

        $this->actingAsAdmin()
             ->getJson('/api/productos')
             ->assertOk()
             ->assertJsonStructure(['data', 'meta']); // Verifica la paginación
    }

    public function test_puede_crear_producto(): void
    {
        $this->actingAsAdmin()
             ->postJson('/api/productos', [
                 'nombre' => 'Laptop Dell',
                 'precio' => 1299.99,
                 'stock' => 10,
             ])
             ->assertCreated()
             ->assertJsonPath('data.nombre', 'Laptop Dell');

        $this->assertDatabaseHas('productos', ['nombre' => 'Laptop Dell']);
    }

    public function test_cliente_no_puede_eliminar(): void
    {
        $cliente = User::factory()->create(['rol' => 'cliente']);
        $categoria = Categoria::create(['nombre' => 'Test', 'slug' => 'test']);
        $producto = Producto::factory()->create(['categoria_id' => $categoria->id]);

        $this->actingAs($cliente, 'sanctum')
             ->deleteJson("/api/productos/{$producto->id}")
             ->assertForbidden(); // Debe regresar error 403 [cite: 610-611]
    }
}