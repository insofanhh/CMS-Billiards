<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;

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
                
                Select::make('price_rate_id')
                    ->label('Bảng giá')
                    ->relationship('priceRate', 'name')
                    ->required()
                    ->preload(),
                
                Repeater::make('orderItems')
                    ->label('Dịch vụ')
                    ->relationship()
                    ->schema([
                        Select::make('service_id')
                            ->label('Dịch vụ')
                            ->relationship('service', 'name')
                            ->required()
                            ->preload(),
                        
                        TextInput::make('qty')
                            ->label('Số lượng')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        
                        TextInput::make('unit_price')
                            ->label('Đơn giá')
                            ->numeric()
                            ->step(0.01)
                            ->required(),
                        
                        TextInput::make('total_price')
                            ->label('Thành tiền')
                            ->numeric()
                            ->step(0.01)
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(2)
                    ->defaultItems(1),
            ]);
    }
}
