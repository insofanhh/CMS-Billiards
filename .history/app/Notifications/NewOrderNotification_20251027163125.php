<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Broadcasting\Channel;
use App\Models\Order;
use App\Models\User;
use Filament\Notifications\Notification as FilamentNotification;

class NewOrderNotification extends Notification implements ShouldBroadcast
{
    use Queueable;

    public function __construct(
        public Order $order
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /**
     * Get the channels the notification should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('admin-notifications'),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function toBroadcast(object $notifiable): array
    {
        return [
            'title' => 'Đơn hàng mới từ QR Code',
            'message' => "Có đơn hàng mới từ bàn {$this->order->table->name} ({$this->order->table->code})",
            'order_id' => $this->order->id,
            'table_name' => $this->order->table->name,
            'table_code' => $this->order->table->code,
            'customer_info' => $this->order->notes,
            'created_at' => now()->toISOString(),
        ];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Đơn hàng mới từ QR Code',
            'message' => "Có đơn hàng mới từ bàn {$this->order->table->name} ({$this->order->table->code})",
            'order_id' => $this->order->id,
            'table_name' => $this->order->table->name,
            'table_code' => $this->order->table->code,
            'customer_info' => $this->order->notes,
            'created_at' => $this->order->created_at->toISOString(),
        ];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Đơn hàng mới từ QR Code',
            'message' => "Có đơn hàng mới từ bàn {$this->order->table->name} ({$this->order->table->code})",
            'order_id' => $this->order->id,
            'table_name' => $this->order->table->name,
            'table_code' => $this->order->table->code,
            'customer_info' => $this->order->notes,
        ];
    }

    // Gửi thông báo Filament realtime
    public static function sendFilamentNotification(Order $order)
    {
        FilamentNotification::make()
            ->title('Đơn hàng mới từ QR Code!')
            ->body("Bàn {$order->table->name} ({$order->table->code}) vừa có đơn hàng mới")
            ->success()
            ->persistent()
            ->send();
    }
}
