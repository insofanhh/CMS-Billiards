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
                
                Select::make('service_id')
                    ->label('Dịch vụ')
                    ->relationship('service', 'name')
                    ->required()
                    ->preload(),
                
                Select::make('status_id')
                    ->label('Trạng thái')
                    ->relationship('status', 'name')
                    ->required()
                    ->preload(),
                
                Select::make('payment_method_id')
                    ->label('Phương thức thanh toán')
                    ->relationship('paymentMethod', 'name')
                    ->required()
                    ->preload(),
                
                Select::make('payment_status_id')
                    ->label('Trạng thái thanh toán')
                    ->relationship('paymentStatus', 'name')
                    ->required()
                    ->preload(),
                
                Select::make('payment_status_id')
                    ->label('Trạng thái thanh toán')
                    ->relationship('paymentStatus', 'name')
                    ->required()
                    ->preload(),
                
                Select::make('payment_status_id')
                    ->label('Trạng thái thanh toán')
                    ->relationship('paymentStatus', 'name')
            ]);
    }
}
