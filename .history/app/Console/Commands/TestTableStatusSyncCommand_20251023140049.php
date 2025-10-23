<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\TablesBilliard;
use App\Models\TableStatus;
use App\Models\OrderStatus;
use App\Models\User;
use App\Models\PriceRate;

class TestTableStatusSyncCommand extends Command
{
    protected $signature = 'test:table-status-sync';
    protected $description = 'Test đồng bộ trạng thái giữa orders và tables_billiards';

    public function handle()
    {
        $this->info('Bắt đầu test đồng bộ trạng thái...');

        // Lấy dữ liệu cần thiết
        $user = User::first();
        $table = TablesBilliard::first();
        $priceRate = PriceRate::first();
        
        if (!$user || !$table || !$priceRate) {
            $this->error('Thiếu dữ liệu cơ bản. Vui lòng chạy seeder trước.');
            return;
        }

        $this->info("Bàn test: {$table->name} (ID: {$table->id})");
        $this->info("Trạng thái ban đầu: " . $table->status->name);

        // Test 1: Tạo đơn hàng mới
        $this->info("\n=== Test 1: Tạo đơn hàng mới ===");
        $order = Order::create([
            'user_id' => $user->id,
            'table_id' => $table->id,
            'price_rate_id' => $priceRate->id,
            'status' => 'pending',
        ]);

        // Gán order_status_id
        $pendingStatus = OrderStatus::where('name', 'Chờ xử lý')->first();
        if ($pendingStatus) {
            $order->order_status_id = $pendingStatus->id;
            $order->save();
        }

        $table->refresh();
        $this->info("Sau khi tạo đơn hàng - Trạng thái bàn: " . $table->status->name);

        // Test 2: Xác nhận đơn hàng
        $this->info("\n=== Test 2: Xác nhận đơn hàng ===");
        $order->confirmOrder();
        $table->refresh();
        $this->info("Sau khi xác nhận - Trạng thái bàn: " . $table->status->name);

        // Test 3: Bắt đầu chơi
        $this->info("\n=== Test 3: Bắt đầu chơi ===");
        $order->startPlaying();
        $table->refresh();
        $this->info("Sau khi bắt đầu chơi - Trạng thái bàn: " . $table->status->name);

        // Test 4: Hoàn thành đơn hàng
        $this->info("\n=== Test 4: Hoàn thành đơn hàng ===");
        $order->finishPlaying();
        $table->refresh();
        $this->info("Sau khi hoàn thành - Trạng thái bàn: " . $table->status->name);

        // Test 5: Test với nhiều đơn hàng
        $this->info("\n=== Test 5: Nhiều đơn hàng cùng lúc ===");
        
        // Tạo đơn hàng thứ nhất
        $order1 = Order::create([
            'user_id' => $user->id,
            'table_id' => $table->id,
            'price_rate_id' => $priceRate->id,
            'status' => 'pending',
        ]);
        
        $order1->confirmOrder();
        $table->refresh();
        $this->info("Sau khi tạo đơn hàng 1 - Trạng thái bàn: " . $table->status->name);

        // Tạo đơn hàng thứ hai
        $order2 = Order::create([
            'user_id' => $user->id,
            'table_id' => $table->id,
            'price_rate_id' => $priceRate->id,
            'status' => 'pending',
        ]);
        
        $order2->confirmOrder();
        $table->refresh();
        $this->info("Sau khi tạo đơn hàng 2 - Trạng thái bàn: " . $table->status->name);

        // Hoàn thành đơn hàng đầu tiên
        $order1->finishPlaying();
        $table->refresh();
        $this->info("Sau khi hoàn thành đơn hàng 1 - Trạng thái bàn: " . $table->status->name);

        // Hoàn thành đơn hàng thứ hai
        $order2->finishPlaying();
        $table->refresh();
        $this->info("Sau khi hoàn thành đơn hàng 2 - Trạng thái bàn: " . $table->status->name);

        // Test 6: Hủy đơn hàng
        $this->info("\n=== Test 6: Hủy đơn hàng ===");
        $order3 = Order::create([
            'user_id' => $user->id,
            'table_id' => $table->id,
            'price_rate_id' => $priceRate->id,
            'status' => 'pending',
        ]);
        
        $order3->confirmOrder();
        $table->refresh();
        $this->info("Sau khi tạo đơn hàng 3 - Trạng thái bàn: " . $table->status->name);

        $order3->cancelOrder();
        $table->refresh();
        $this->info("Sau khi hủy đơn hàng 3 - Trạng thái bàn: " . $table->status->name);

        $this->info("\n✅ Hoàn thành test đồng bộ trạng thái!");
        
        // Cleanup
        $this->info("\nDọn dẹp dữ liệu test...");
        Order::whereIn('id', [$order->id, $order1->id, $order2->id, $order3->id])->delete();
        
        // Reset trạng thái bàn về trống
        $availableStatus = TableStatus::where('name', 'Trống')->first();
        if ($availableStatus) {
            $table->update(['status_id' => $availableStatus->id]);
        }
        
        $this->info("Đã reset trạng thái bàn về: " . $table->fresh()->status->name);
    }
}
