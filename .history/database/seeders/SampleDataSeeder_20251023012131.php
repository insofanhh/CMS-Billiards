<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TableType;
use App\Models\TableStatus;
use App\Models\TablesBilliard;
use App\Models\PriceRate;
use App\Models\User;
use App\Models\Service;
use App\Models\OrderStatus;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo TableType
        $standardType = TableType::firstOrCreate([
            'name' => 'Standard'
        ], [
            'description' => 'Bàn billard tiêu chuẩn'
        ]);

        $vipType = TableType::firstOrCreate([
            'name' => 'VIP'
        ], [
            'description' => 'Bàn billard VIP'
        ]);

        // Tạo TableStatus
        $availableStatus = TableStatus::firstOrCreate([
            'name' => 'Trống'
        ], [
            'description' => 'Bàn trống, có thể đặt',
            'color' => '#10b981'
        ]);

        $inUseStatus = TableStatus::firstOrCreate([
            'name' => 'Đang sử dụng'
        ], [
            'description' => 'Bàn đang có khách chơi',
            'color' => '#ef4444'
        ]);

        $maintenanceStatus = TableStatus::firstOrCreate([
            'name' => 'Bảo trì'
        ], [
            'description' => 'Bàn đang bảo trì',
            'color' => '#f59e0b'
        ]);

        $inactiveStatus = TableStatus::firstOrCreate([
            'name' => 'Không hoạt động'
        ], [
            'description' => 'Bàn tạm thời không hoạt động',
            'color' => '#6b7280'
        ]);

        // Tạo OrderStatus
        $pendingOrderStatus = OrderStatus::firstOrCreate([
            'name' => 'Chờ xử lý'
        ], [
            'description' => 'Đơn hàng vừa được tạo, chờ xác nhận',
            'color' => '#6b7280'
        ]);

        $confirmedOrderStatus = OrderStatus::firstOrCreate([
            'name' => 'Đã xác nhận'
        ], [
            'description' => 'Đơn hàng đã được xác nhận, sẵn sàng chơi',
            'color' => '#3b82f6'
        ]);

        $inProgressOrderStatus = OrderStatus::firstOrCreate([
            'name' => 'Đang chơi'
        ], [
            'description' => 'Khách hàng đang chơi',
            'color' => '#f59e0b'
        ]);

        $completedOrderStatus = OrderStatus::firstOrCreate([
            'name' => 'Hoàn thành'
        ], [
            'description' => 'Đơn hàng đã hoàn thành',
            'color' => '#10b981'
        ]);

        $cancelledOrderStatus = OrderStatus::firstOrCreate([
            'name' => 'Đã hủy'
        ], [
            'description' => 'Đơn hàng đã bị hủy',
            'color' => '#ef4444'
        ]);

        // Tạo TablesBilliard
        TablesBilliard::firstOrCreate([
            'code' => 'T01'
        ], [
            'name' => 'Bàn 01',
            'table_type_id' => $standardType->id,
            'status_id' => $availableStatus->id,
            'seats' => 4,
            'location' => 'Tầng 1'
        ]);

        TablesBilliard::firstOrCreate([
            'code' => 'T02'
        ], [
            'name' => 'Bàn 02',
            'table_type_id' => $vipType->id,
            'status_id' => $availableStatus->id,
            'seats' => 6,
            'location' => 'Tầng 2'
        ]);

        // Tạo PriceRate
        PriceRate::firstOrCreate([
            'table_type_id' => $standardType->id
        ], [
            'price_per_hour' => 100000,
            'active' => true
        ]);

        PriceRate::firstOrCreate([
            'table_type_id' => $vipType->id
        ], [
            'price_per_hour' => 150000,
            'active' => true
        ]);

        // Tạo Services
        Service::firstOrCreate([
            'name' => 'Nước uống'
        ], [
            'description' => 'Các loại nước uống',
            'price' => 15000,
            'charge_type' => 'per_item',
            'active' => true
        ]);

        Service::firstOrCreate([
            'name' => 'Đồ ăn nhẹ'
        ], [
            'description' => 'Các loại đồ ăn nhẹ',
            'price' => 25000,
            'charge_type' => 'per_item',
            'active' => true
        ]);

        // Tạo User nếu chưa có
        if (User::count() === 0) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]);
        }
    }
}