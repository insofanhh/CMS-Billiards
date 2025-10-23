<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\TableStatus;
use App\Models\OrderStatus;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        $this->syncTableStatus($order);
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Sync khi order_status_id thay đổi hoặc khi có thay đổi quan trọng khác
        if ($order->wasChanged('order_status_id') || 
            $order->wasChanged('status') || 
            $order->wasChanged('end_at')) {
            $this->syncTableStatus($order);
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        // Khi xóa đơn hàng, đặt bàn về trạng thái trống
        if ($order->table_id) {
            $availableStatus = TableStatus::where('name', 'Trống')->first();
            if ($availableStatus) {
                $order->table->update(['status_id' => $availableStatus->id]);
            }
        }
    }

    /**
     * Đồng bộ trạng thái bàn dựa trên trạng thái đơn hàng
     */
    private function syncTableStatus(Order $order): void
    {
        if (!$order->table_id || !$order->orderStatus) {
            return;
        }

        $tableStatusName = match($order->orderStatus->name) {
            'Chờ xử lý' => 'Trống', // Đơn mới tạo, bàn vẫn trống
            'Đã xác nhận' => 'Trống', // Đã xác nhận nhưng chưa bắt đầu chơi
            'Đang chơi' => 'Đang sử dụng', // Đang chơi
            'Hoàn thành' => 'Trống', // Hoàn thành, bàn trống
            'Đã hủy' => 'Trống', // Hủy đơn, bàn trống
            default => null
        };

        if ($tableStatusName) {
            $tableStatus = TableStatus::where('name', $tableStatusName)->first();
            if ($tableStatus && $order->table) {
                // Lưu trạng thái cũ để log
                $oldStatusName = $order->table->status->name;
                
                // Đảm bảo cập nhật trạng thái bàn
                $order->table->update(['status_id' => $tableStatus->id]);
                
                // Refresh để lấy trạng thái mới
                $order->table->refresh();
                
                // Log để debug
                Log::info("Đã cập nhật trạng thái bàn {$order->table->code} từ '{$oldStatusName}' sang '{$order->table->status->name}' khi đơn hàng {$order->order_code} chuyển sang '{$order->orderStatus->name}'");
            }
        }
    }
}