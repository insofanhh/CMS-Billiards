<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\TableStatus;
use App\Models\OrderStatus;
use App\Events\OrderStatusChanged;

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
            
            // Broadcast event khi status thay đổi
            try {
                broadcast(new OrderStatusChanged($order))->toOthers();
            } catch (\Exception $e) {
                \Log::error('Lỗi broadcast OrderStatusChanged: ' . $e->getMessage());
            }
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
        if (!$order->table_id || !$order->table) {
            return;
        }

        // Kiểm tra xem có đơn hàng nào khác đang active cho bàn này không
        $activeOrders = Order::where('table_id', $order->table_id)
            ->where('id', '!=', $order->id)
            ->where(function($query) {
                $query->whereHas('orderStatus', function($subQuery) {
                    $subQuery->whereIn('name', ['Chờ xử lý', 'Đã xác nhận', 'Đang chơi']);
                })
                ->orWhereIn('status', ['pending', 'active', 'in_progress']);
            })
            ->exists();

        // Nếu có đơn hàng khác đang active, bàn vẫn đang sử dụng
        if ($activeOrders) {
            $inUseStatus = TableStatus::where('name', 'Đang sử dụng')->first();
            if ($inUseStatus) {
                $order->table->update(['status_id' => $inUseStatus->id]);
            }
            return;
        }

        // Nếu không có đơn hàng nào khác active, cập nhật theo đơn hàng hiện tại
        $tableStatusName = $this->getTableStatusName($order);

        if ($tableStatusName) {
            $tableStatus = TableStatus::where('name', $tableStatusName)->first();
            if ($tableStatus) {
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