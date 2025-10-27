<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Broadcasting\Channel;
use App\Models\Order;
use App\Models\Service;

class ServiceAddedNotification extends Notification implements ShouldBroadcast
{
    use Queueable;

    public function __construct(
        public Order $order,
        public Service $service,
        public int $quantity
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('admin-notifications'),
        ];
    }

    public function toBroadcast(object $notifiable): array
    {
        return [
            'title' => 'Đã thêm dịch vụ mới',
            'message' => "Bàn {$this->order->table->name} ({$this->order->table->code}) - {$this->service->name} x{$this->quantity}",
            'order_id' => $this->order->id,
            'table_name' => $this->order->table->name,
            'table_code' => $this->order->table->code,
            'service_name' => $this->service->name,
            'quantity' => $this->quantity,
            'created_at' => now()->toISOString(),
        ];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Đã thêm dịch vụ mới',
            'message' => "Bàn {$this->order->table->name} ({$this->order->table->code}) - {$this->service->name} x{$this->quantity}",
            'order_id' => $this->order->id,
            'table_name' => $this->order->table->name,
            'table_code' => $this->order->table->code,
            'service_name' => $this->service->name,
            'quantity' => $this->quantity,
            'created_at' => now()->toISOString(),
        ];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Đã thêm dịch vụ mới',
            'message' => "Bàn {$this->order->table->name} ({$this->order->table->code}) - {$this->service->name} x{$this->quantity}",
            'order_id' => $this->order->id,
            'table_name' => $this->order->table->name,
            'table_code' => $this->order->table->code,
            'service_name' => $this->service->name,
            'quantity' => $this->quantity,
        ];
    }
}

