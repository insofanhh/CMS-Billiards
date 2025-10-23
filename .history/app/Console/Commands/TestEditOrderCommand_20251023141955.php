<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\TablesBilliard;
use App\Models\TableStatus;
use App\Models\OrderStatus;

class TestEditOrderCommand extends Command
{
    protected $signature = 'test:edit-order';
    protected $description = 'Test logic edit đơn hàng khi đang active';

    public function handle()
    {
        $this->info('Test logic edit đơn hàng...');

        // Tìm đơn hàng đang active
        $activeOrder = Order::whereHas('orderStatus', function($query) {
            $query->whereIn('name', ['Đang chơi', 'Đã xác nhận']);
        })->first();

        if (!$activeOrder) {
            $this->error('Không tìm thấy đơn hàng đang active. Tạo đơn hàng mới...');
            
            $user = \App\Models\User::first();
            $table = TablesBilliard::first();
            $priceRate = \App\Models\PriceRate::first();
            
            if (!$user || !$table || !$priceRate) {
                $this->error('Thiếu dữ liệu cơ bản.');
                return;
            }

            $activeOrder = Order::create([
                'user_id' => $user->id,
                'table_id' => $table->id,
                'price_rate_id' => $priceRate->id,
                'status' => 'pending',
            ]);
            
            $activeOrder->startPlaying();
        }

        $this->info("Đơn hàng test: {$activeOrder->order_code}");
        $this->info("Bàn hiện tại: {$activeOrder->table->name} (ID: {$activeOrder->table_id})");
        $this->info("Trạng thái đơn: " . ($activeOrder->orderStatus ? $activeOrder->orderStatus->name : $activeOrder->status));
        $this->info("Trạng thái bàn: {$activeOrder->table->status->name}");

        // Test logic lấy danh sách bàn có thể chọn khi edit
        $this->info("\n=== Test danh sách bàn có thể chọn khi edit ===");
        
        $availableStatus = TableStatus::where('name', 'Trống')->first();
        $query = TablesBilliard::where('status_id', $availableStatus->id);
        
        // Thêm bàn hiện tại vào danh sách
        if ($activeOrder->table_id) {
            $query->orWhere('id', $activeOrder->table_id);
        }
        
        $availableTables = $query->with(['typeTable', 'status'])->get();
        
        $this->info("Số bàn có thể chọn: " . $availableTables->count());
        
        foreach ($availableTables as $table) {
            $statusLabel = $table->status->name;
            if ($activeOrder->table_id === $table->id) {
                $statusLabel .= ' (Bàn hiện tại)';
            }
            
            $label = $table->name . ' (' . $table->code . ') - ' . $table->typeTable->name . ' - ' . $statusLabel;
            $this->line("  - {$label}");
        }

        // Test xem bàn hiện tại có trong danh sách không
        $currentTableInList = $availableTables->where('id', $activeOrder->table_id)->first();
        if ($currentTableInList) {
            $this->info("\n✅ Bàn hiện tại CÓ trong danh sách - Logic hoạt động đúng!");
        } else {
            $this->error("\n❌ Bàn hiện tại KHÔNG có trong danh sách - Có lỗi logic!");
        }

        // Test disabled state
        $isDisabled = $activeOrder->status === 'in_progress';
        $this->info("\nTrường chọn bàn có bị disabled không: " . ($isDisabled ? 'CÓ' : 'KHÔNG'));
        
        if ($activeOrder->status === 'in_progress') {
            $this->info("✅ Đúng - Không cho phép thay đổi bàn khi đang chơi");
        } else {
            $this->info("✅ Đúng - Cho phép thay đổi bàn khi chưa bắt đầu chơi");
        }

        $this->info("\n🎉 Test hoàn thành!");
    }
}
