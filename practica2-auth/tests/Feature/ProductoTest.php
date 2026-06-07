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
        // Le decimos a VS Code que confíe en que $admin es un Usuario
        /** @var User $admin */
        $admin = User::factory()->create(['rol' => 'admin']);
        
        return $this->actingAs($admin, 'sanctum');
    }

    public function test_puede_listar_productos(): void
    {
        $categoria = Categoria::create(['nombre' => 'Test', 'slug' => 'test']);
        Producto::factory(5)->create(['categoria_id' => $categoria->id]);

        $this->actingAsAdmin()
             ->getJson('/api/productos')
             ->assertOk()
             ->assertJsonStructure(['data', 'meta']); 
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
        // Le decimos a VS Code que confíe en que $cliente es un Usuario
        /** @var User $cliente */
        $cliente = User::factory()->create(['rol' => 'cliente']);
        $categoria = Categoria::create(['nombre' => 'Test', 'slug' => 'test']);
        $producto = Producto::factory()->create(['categoria_id' => $categoria->id]);

        $this->actingAs($cliente, 'sanctum')
             ->deleteJson("/api/productos/{$producto->id}")
             ->assertForbidden(); 
    }
}