<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('table_id')
                    ->label('Chọn bàn')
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
                    ->searchable()
                    ->preload(),
                
                Select::make('price_rate_id')
                    ->label('Bảng giá/giờ')
                    ->options(function () {
                        return \App\Models\PriceRate::with('tableType')
                            ->where('active', true)
                            ->get()
                            ->mapWithKeys(function ($priceRate) {
                                $label = $priceRate->tableType->name . ' - ' . number_format($priceRate->price_per_hour, 0, ',', '.') . ' VND/giờ';
                                return [$priceRate->id => $label];
                            });
                    })
                    ->required()
                    ->searchable(),
                
                Select::make('services')
                    ->label('Dịch vụ bổ sung')
                    ->options(function () {
                        return \App\Models\Service::where('active', true)
                            ->get()
                            ->mapWithKeys(function ($service) {
                                return [$service->id => $service->name . ' - ' . number_format($service->price, 0, ',', '.') . ' VND'];
                            });
                    })
                    ->multiple()
                    ->searchable(),
                
                DateTimePicker::make('start_at')
                    ->label('Thời gian bắt đầu')
                    ->seconds(false),
                
                DateTimePicker::make('end_at')
                    ->label('Thời gian kết thúc')
                    ->seconds(false),
                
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
                
                TextInput::make('total_play_time_minutes')
                    ->label('Tổng thời gian (phút)')
                    ->numeric()
                    ->disabled(),
                
                TextInput::make('total_paid')
                    ->label('Tổng tiền (VND)')
                    ->numeric()
                    ->disabled(),
                
                Textarea::make('notes')
                    ->label('Ghi chú')
                    ->rows(3),
            ]);
    }
}
