<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\TableStatus;
use App\Models\OrderStatus;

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
        // Sync khi order_status_id hoặc status thay đổi
        if ($order->wasChanged('order_status_id') || $order->wasChanged('status')) {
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
        if (!$order->table_id) {
            return;
        }

        // Lấy trạng thái bàn dựa trên order_status_id hoặc status
        $tableStatusName = $this->getTableStatusName($order);

        if ($tableStatusName) {
            $tableStatus = TableStatus::where('name', $tableStatusName)->first();
            if ($tableStatus && $order->table) {
                $order->table->update(['status_id' => $tableStatus->id]);
            }
        }
    }

    /**
     * Xác định trạng thái bàn dựa trên đơn hàng
     */
    private function getTableStatusName(Order $order): ?string
    {
        // Ưu tiên sử dụng orderStatus nếu có
        if ($order->orderStatus) {
            return match($order->orderStatus->name) {
                'Chờ xử lý' => 'Đang sử dụng', // Đơn mới tạo, bàn đã được đặt
                'Đã xác nhận' => 'Đang sử dụng', // Đã xác nhận, bàn đang được sử dụng
                'Đang chơi' => 'Đang sử dụng', // Đang chơi
                'Hoàn thành' => 'Trống', // Hoàn thành, bàn trống
                'Đã hủy' => 'Trống', // Hủy đơn, bàn trống
                default => null
            };
        }

        // Fallback sử dụng status cũ
        return match($order->status) {
            'pending' => 'Đang sử dụng', // Đơn chờ xử lý
            'active', 'in_progress' => 'Đang sử dụng', // Đang hoạt động
            'completed' => 'Trống', // Hoàn thành
            'cancelled' => 'Trống', // Đã hủy
            default => null
        };
    }
}