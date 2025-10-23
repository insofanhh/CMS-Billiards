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
            'name' => 'available'
        ], [
            'description' => 'Bàn trống'
        ]);

        $inUseStatus = TableStatus::firstOrCreate([
            'name' => 'in_use'
        ], [
            'description' => 'Bàn đang sử dụng'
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