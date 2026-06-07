<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Pedido;

class NuevoPedidoRecibido implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Pedido $pedido) {}

    // 🛡️ El canal VIP: Solo admins pueden escuchar aquí
    public function broadcastOn(): array 
    {
        return [new PrivateChannel('admin-panel')];
    }

    // 📦 Los datos que viajarán mágicamente hacia Vue
    public function broadcastWith(): array 
    {
        return [
            'id' => $this->pedido->id,
            'total' => $this->pedido->total,
            'cliente' => $this->pedido->user->name,
            'items' => $this->pedido->items->count(),
            'created_at' => $this->pedido->created_at->format('H:i:s'),
        ];
    }
}