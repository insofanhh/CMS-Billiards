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
        $order = Order::with(['table', 'orderStatus'])->first();
        
        if (!$order) {
            $this->error('Không tìm thấy đơn hàng nào để test');
            return;
        }
        
        $this->info("Tìm thấy đơn hàng: {$order->order_code}");
        $this->info("Trạng thái đơn hàng hiện tại: {$order->orderStatus->name}");
        $this->info("Trạng thái bàn hiện tại: {$order->table->status->name}");
        
        // Test chuyển sang đang chơi
        $this->info('Chuyển đơn hàng sang trạng thái "Đang chơi"...');
        $order->startPlaying();
        
        // Refresh để lấy dữ liệu mới
        $order->refresh();
        $order->load(['table.status', 'orderStatus']);
        
        $this->info("Sau khi bắt đầu chơi:");
        $this->info("Trạng thái đơn hàng: {$order->orderStatus->name}");
        $this->info("Trạng thái bàn: {$order->table->status->name}");
        
        if ($order->table->status->name === 'Đang sử dụng') {
            $this->info('✅ Test thành công! Trạng thái bàn đã được đồng bộ sang "Đang sử dụng".');
        } else {
            $this->error('❌ Test thất bại! Trạng thái bàn chưa được đồng bộ sang "Đang sử dụng".');
        }
        
        // Test chuyển sang hoàn thành
        $this->info('Chuyển đơn hàng sang trạng thái "Hoàn thành"...');
        $order->finishPlaying();
        
        // Refresh để lấy dữ liệu mới
        $order->refresh();
        $order->load(['table.status', 'orderStatus']);
        
        $this->info("Sau khi hoàn thành:");
        $this->info("Trạng thái đơn hàng: {$order->orderStatus->name}");
        $this->info("Trạng thái bàn: {$order->table->status->name}");
        
        if ($order->table->status->name === 'Trống') {
            $this->info('✅ Test thành công! Trạng thái bàn đã được đồng bộ sang "Trống".');
        } else {
            $this->error('❌ Test thất bại! Trạng thái bàn chưa được đồng bộ sang "Trống".');
        }
        
        $this->info('Hoàn thành test!');
    }
}