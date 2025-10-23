<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Order;
use App\Models\TablesBilliard;
use App\Models\TableStatus;
use App\Models\OrderStatus;
use App\Models\TableType;
use App\Models\PriceRate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderTableStatusSyncTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $table;
    protected $priceRate;
    protected $tableStatuses;
    protected $orderStatuses;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Tạo dữ liệu test
        $this->user = User::factory()->create();
        
        // Tạo table statuses
        $this->tableStatuses = [
            'available' => TableStatus::create(['name' => 'Trống', 'color' => '#10b981']),
            'in_use' => TableStatus::create(['name' => 'Đang sử dụng', 'color' => '#ef4444']),
        ];
        
        // Tạo order statuses
        $this->orderStatuses = [
            'pending' => OrderStatus::create(['name' => 'Chờ xử lý', 'color' => '#6b7280']),
            'confirmed' => OrderStatus::create(['name' => 'Đã xác nhận', 'color' => '#3b82f6']),
            'in_progress' => OrderStatus::create(['name' => 'Đang chơi', 'color' => '#f59e0b']),
            'completed' => OrderStatus::create(['name' => 'Hoàn thành', 'color' => '#10b981']),
            'cancelled' => OrderStatus::create(['name' => 'Đã hủy', 'color' => '#ef4444']),
        ];
        
        // Tạo table type và price rate
        $tableType = TableType::create(['name' => 'Standard']);
        $this->priceRate = PriceRate::create([
            'table_type_id' => $tableType->id,
            'price_per_hour' => 100000,
            'active' => true
        ]);
        
        // Tạo bàn
        $this->table = TablesBilliard::create([
            'code' => 'T01',
            'name' => 'Bàn 01',
            'table_type_id' => $tableType->id,
            'status_id' => $this->tableStatuses['available']->id,
            'seats' => 4,
        ]);
    }

    /** @test */
    public function table_status_changes_to_in_use_when_order_created()
    {
        // Tạo đơn hàng mới
        $order = Order::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'price_rate_id' => $this->priceRate->id,
            'order_status_id' => $this->orderStatuses['pending']->id,
            'status' => 'pending',
        ]);

        // Kiểm tra trạng thái bàn đã chuyển thành "Đang sử dụng"
        $this->table->refresh();
        $this->assertEquals($this->tableStatuses['in_use']->id, $this->table->status_id);
    }

    /** @test */
    public function table_status_changes_to_available_when_order_completed()
    {
        // Tạo đơn hàng và chuyển sang trạng thái đang chơi
        $order = Order::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'price_rate_id' => $this->priceRate->id,
            'order_status_id' => $this->orderStatuses['in_progress']->id,
            'status' => 'in_progress',
        ]);

        // Hoàn thành đơn hàng
        $order->finishPlaying();

        // Kiểm tra trạng thái bàn đã chuyển thành "Trống"
        $this->table->refresh();
        $this->assertEquals($this->tableStatuses['available']->id, $this->table->status_id);
    }

    /** @test */
    public function table_status_remains_in_use_when_multiple_active_orders()
    {
        // Tạo đơn hàng đầu tiên
        $order1 = Order::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'price_rate_id' => $this->priceRate->id,
            'order_status_id' => $this->orderStatuses['in_progress']->id,
            'status' => 'in_progress',
        ]);

        // Tạo đơn hàng thứ hai cho cùng bàn
        $order2 = Order::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'price_rate_id' => $this->priceRate->id,
            'order_status_id' => $this->orderStatuses['pending']->id,
            'status' => 'pending',
        ]);

        // Hoàn thành đơn hàng đầu tiên
        $order1->finishPlaying();

        // Bàn vẫn phải ở trạng thái "Đang sử dụng" vì còn đơn hàng thứ hai
        $this->table->refresh();
        $this->assertEquals($this->tableStatuses['in_use']->id, $this->table->status_id);

        // Hoàn thành đơn hàng thứ hai
        $order2->finishPlaying();

        // Bây giờ bàn mới chuyển về "Trống"
        $this->table->refresh();
        $this->assertEquals($this->tableStatuses['available']->id, $this->table->status_id);
    }

    /** @test */
    public function table_status_changes_to_available_when_order_cancelled()
    {
        // Tạo đơn hàng
        $order = Order::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'price_rate_id' => $this->priceRate->id,
            'order_status_id' => $this->orderStatuses['confirmed']->id,
            'status' => 'active',
        ]);

        // Hủy đơn hàng
        $order->cancelOrder();

        // Kiểm tra trạng thái bàn đã chuyển thành "Trống"
        $this->table->refresh();
        $this->assertEquals($this->tableStatuses['available']->id, $this->table->status_id);
    }

    /** @test */
    public function table_status_changes_to_available_when_order_deleted()
    {
        // Tạo đơn hàng
        $order = Order::create([
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'price_rate_id' => $this->priceRate->id,
            'order_status_id' => $this->orderStatuses['in_progress']->id,
            'status' => 'in_progress',
        ]);

        // Xóa đơn hàng
        $order->delete();

        // Kiểm tra trạng thái bàn đã chuyển thành "Trống"
        $this->table->refresh();
        $this->assertEquals($this->tableStatuses['available']->id, $this->table->status_id);
    }
}
