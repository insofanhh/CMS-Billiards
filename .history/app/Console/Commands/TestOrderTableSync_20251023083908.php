<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\TablesBilliard;
use App\Models\TableStatus;

class TestOrderTableSync extends Command
{
    protected $signature = 'test:order-table-sync';
    protected $description = 'Test đồng bộ trạng thái giữa Order và TablesBilliard';

    public function handle()
    {
        $this->info('Bắt đầu test đồng bộ trạng thái...');
        
        // Lấy đơn hàng đầu tiên
        $order = Order::with(['table.status', 'orderStatus'])->first();
        
        if (!$order) {
            $this->error('Không tìm thấy đơn hàng nào để test');
            return;
        }
        
        $this->info("Tìm thấy đơn hàng: {$order->order_code}");
        $this->info("Trạng thái đơn hàng hiện tại: {$order->orderStatus->name}");
        $this->info("Trạng thái bàn hiện tại: {$order->table->status->name}");
        $this->info("Table Status ID: {$order->table->status_id}");
        
        // Kiểm tra trực tiếp database
        $tableFromDb = TablesBilliard::find($order->table_id);
        $this->info("Table Status ID từ DB: {$tableFromDb->status_id}");
        $this->info("Table Status từ DB: {$tableFromDb->status->name}");
        
        // Test chuyển sang đang chơi
        $this->info('Chuyển đơn hàng sang trạng thái "Đang chơi"...');
        $order->startPlaying();
        
        // Kiểm tra trực tiếp database
        $tableFromDb->refresh();
        $this->info("Sau khi bắt đầu chơi - Table Status ID từ DB: {$tableFromDb->status_id}");
        $this->info("Sau khi bắt đầu chơi - Table Status từ DB: {$tableFromDb->status->name}");
        
        // Test chuyển sang hoàn thành
        $this->info('Chuyển đơn hàng sang trạng thái "Hoàn thành"...');
        $order->finishPlaying();
        
        // Kiểm tra trực tiếp database
        $tableFromDb->refresh();
        $this->info("Sau khi hoàn thành - Table Status ID từ DB: {$tableFromDb->status_id}");
        $this->info("Sau khi hoàn thành - Table Status từ DB: {$tableFromDb->status->name}");
        
        $this->info('Hoàn thành test!');
    }
}