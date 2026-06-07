<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Producto;
use App\Jobs\EnviarConfirmacionPedido;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

// 1. IMPORTAMOS LOS EVENTOS AQUÍ ARRIBA (Esto quita el error rojo)
use App\Events\NuevoPedidoRecibido;
use App\Events\StockBajoAlerta;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        $pedido = DB::transaction(function () use ($request) {
            $p = Pedido::create([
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
                $producto = Producto::find($item['producto_id']);
                $producto->decrement('stock', $item['cantidad']);

                // 2. LLAMAMOS AL EVENTO DE FORMA LIMPIA
                if ($producto->fresh()->stock <= 5) {
                    broadcast(new StockBajoAlerta($producto, $producto->fresh()->stock));
                }
            }
            return $p;
        });

        // 3. LLAMAMOS AL EVENTO DE FORMA LIMPIA
        broadcast(new NuevoPedidoRecibido($pedido))->toOthers();

        EnviarConfirmacionPedido::dispatch($pedido)->delay(now()->addSeconds(5));

        return response()->json(['pedido_id' => $pedido->id], 201);
    }

    public function show(Pedido $pedido)
    {
        return response()->json($pedido);
    }
}