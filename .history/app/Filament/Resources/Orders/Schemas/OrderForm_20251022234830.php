<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('table_id')
                    ->label('Bàn')
                    ->options(function () {
                        return \App\Models\TablesBilliard::all()
                            ->mapWithKeys(function ($table) {
                                return [$table->id => $table->name . ' (' . $table->code . ')'];
                            });
                    })
                    ->required()
                    ->searchable(),
                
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
                
                Select::make('price_rate_id')
                    ->label('Bảng giá')
                    ->options(function () {
                        return \App\Models\PriceRate::with('tableType')
                            ->get()
                            ->mapWithKeys(function ($priceRate) {
                                $label = $priceRate->tableType->name . ' - ' . number_format($priceRate->price_per_hour) . ' VND/giờ';
                                return [$priceRate->id => $label];
                            });
                    })
                    ->required()
                    ->searchable(),
                
                Select::make('status')
                    ->label('Trạng thái')
                    ->options([
                        'pending' => 'Chờ xử lý',
                        'confirmed' => 'Đã xác nhận',
                        'in_progress' => 'Đang chơi',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy',
                    ])
                    ->required()
                    ->default('pending'),
            ]);
    }
}
