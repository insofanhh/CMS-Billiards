<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use App\Models\Service;

class ServiceAddedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;
    public $service;
    public $quantity;

    public function __construct(Order $order, Service $service, int $quantity)
    {
        $this->order = $order;
        $this->service = $service;
        $this->quantity = $quantity;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('admin-notifications'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'service.added';
    }

    public function broadcastWith(): array
    {
        return [
            'title' => 'Dịch vụ mới được thêm',
            'message' => "Bàn {$this->order->table->name} ({$this->order->table->code}) đã thêm {$this->quantity}x {$this->service->name}",
            'order_id' => $this->order->id,
            'order_code' => $this->order->order_code,
            'table_name' => $this->order->table->name,
            'table_code' => $this->order->table->code,
            'service_name' => $this->service->name,
            'quantity' => $this->quantity,
            'created_at' => now()->toISOString(),
        ];
    }
}

