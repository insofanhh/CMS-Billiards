<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('table_id')
                    ->label('Bàn')
                    ->relationship('table', 'name')
                    ->required()
                    ->preload(),
                
                Select::make('user_id')
                    ->label('Khách hàng')
                    ->relationship('user', 'name')
                    ->required()
                    ->preload(),
                
                Select::make('services')
                    ->label('Dịch vụ')
                    ->relationship('services', 'name')
                    ->multiple()
                    ->preload(),
                
                Select::make('status')
                    ->label('Trạng thái')
                    ->options([
                        'pending' => 'Chờ xử lý',
                        'active' => 'Đang hoạt động',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy'
                    ])
                    ->default('pending')
                    ->required(),
                
                Select::make('price_rate_id')
                    ->label('Bảng giá')
                    ->relationship('priceRate', 'name')
                    ->required()
                    ->preload(),
                
                Select::make('applied_discount_id')
                    ->label('Mã giảm giá')
                    ->relationship('appliedDiscount', 'code')
                    ->preload()
            ]);
    }
}
