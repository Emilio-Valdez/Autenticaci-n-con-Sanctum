<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Producto;
use App\Jobs\EnviarConfirmacionPedido;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // <-- Agregamos esta clase oficial de Laravel

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        // 1. Guardamos todo en una transacción (si algo falla, se cancela todo)
        $pedido = DB::transaction(function () use ($request) {
            $p = Pedido::create([
                // Usamos la fachada Auth para que VS Code lo entienda perfectamente
                'user_id' => Auth::id(), 
                'total' => collect($request->items)->sum(fn($i) => $i['precio'] * $i['cantidad']),
            ]);

            foreach ($request->items as $item) {
                $p->items()->create([
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                ]);
                
                // Descontamos del stock
                Producto::find($item['producto_id'])->decrement('stock', $item['cantidad']);
            }
            return $p;
        });

        // 2. DESPACHAMOS EL JOB A LA COLA (Con retraso de 5 segundos para que Vue lo alcance a ver "Procesando")
        EnviarConfirmacionPedido::dispatch($pedido)->delay(now()->addSeconds(5));

        return response()->json(['pedido_id' => $pedido->id], 201);
    }

    // Vue necesita este método para preguntar "¿El email ya se envió?"
    public function show(Pedido $pedido)
    {
        return response()->json($pedido);
    }
}