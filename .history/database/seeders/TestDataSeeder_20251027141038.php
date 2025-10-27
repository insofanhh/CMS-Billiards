<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TablesBilliard;
use App\Models\TableType;
use App\Models\TableStatus;
use App\Models\PriceRate;
use App\Models\Service;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo table types
        $standardType = TableType::firstOrCreate(['name' => 'Standard'], [
            'description' => 'Bàn billiard tiêu chuẩn'
        ]);

        $vipType = TableType::firstOrCreate(['name' => 'VIP'], [
            'description' => 'Bàn billiard VIP'
        ]);

        // Tạo table statuses
        $availableStatus = TableStatus::firstOrCreate(['name' => 'Trống'], [
            'color' => '#10b981'
        ]);

        $inUseStatus = TableStatus::firstOrCreate(['name' => 'Đang sử dụng'], [
            'color' => '#ef4444'
        ]);

        // Tạo price rates
        $standardRate = PriceRate::firstOrCreate([
            'name' => 'Giờ thường',
            'table_type_id' => $standardType->id
        ], [
            'price_per_hour' => 50000,
            'description' => 'Giá giờ thường cho bàn standard'
        ]);

        $vipRate = PriceRate::firstOrCreate([
            'name' => 'Giờ VIP',
            'table_type_id' => $vipType->id
        ], [
            'price_per_hour' => 80000,
            'description' => 'Giá giờ VIP'
        ]);

        // Tạo services
        Service::firstOrCreate(['name' => 'Nước ngọt'], [
            'description' => 'Coca Cola, Pepsi, Sprite',
            'price' => 15000,
            'charge_type' => 'per_unit',
            'active' => true
        ]);

        Service::firstOrCreate(['name' => 'Bia'], [
            'description' => 'Bia Saigon, Tiger, Heineken',
            'price' => 25000,
            'charge_type' => 'per_unit',
            'active' => true
        ]);

        Service::firstOrCreate(['name' => 'Snack'], [
            'description' => 'Bánh kẹo, đồ ăn vặt',
            'price' => 20000,
            'charge_type' => 'per_unit',
            'active' => true
        ]);

        // Tạo bàn test
        for ($i = 1; $i <= 5; $i++) {
            TablesBilliard::firstOrCreate(['code' => "B{$i}"], [
                'name' => "Bàn số {$i}",
                'table_type_id' => $i <= 3 ? $standardType->id : $vipType->id,
                'status_id' => $availableStatus->id,
                'seats' => 4,
                'location' => $i <= 3 ? 'Tầng 1' : 'Tầng 2'
            ]);
        }

        $this->command->info('Đã tạo dữ liệu test thành công!');
    }
}
