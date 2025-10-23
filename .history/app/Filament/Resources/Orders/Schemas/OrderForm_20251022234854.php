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
                Section::make('Thông tin đơn hàng')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('table_id')
                                    ->label('Chọn bàn')
                                    ->options(function () {
                                        return \App\Models\TablesBilliard::where('status_id', function($query) {
                                            $query->select('id')
                                                ->from('table_statuses')
                                                ->where('name', 'available')
                                                ->limit(1);
                                        })
                                        ->get()
                                        ->mapWithKeys(function ($table) {
                                            return [$table->id => $table->name . ' (' . $table->code . ')'];
                                        });
                                    })
                                    ->required()
                                    ->searchable()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        if ($state) {
                                            $table = \App\Models\TablesBilliard::find($state);
                                            if ($table && $table->typeTable) {
                                                $priceRate = \App\Models\PriceRate::where('table_type_id', $table->table_type_id)
                                                    ->where('active', true)
                                                    ->first();
                                                if ($priceRate) {
                                                    $set('price_rate_id', $priceRate->id);
                                                }
                                            }
                                        }
                                    }),
                                
                                Select::make('user_id')
                                    ->label('Khách hàng')
                                    ->relationship('user', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                            ]),
                        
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
                            ->relationship('services', 'name')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->name . ' - ' . number_format($record->price, 0, ',', '.') . ' VND'),
                        
                        Textarea::make('notes')
                            ->label('Ghi chú')
                            ->rows(3)
                            ->placeholder('Ghi chú thêm về đơn hàng...'),
                    ]),
                
                Section::make('Quản lý thời gian chơi')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                DateTimePicker::make('start_at')
                                    ->label('Thời gian bắt đầu')
                                    ->seconds(false)
                                    ->displayFormat('d/m/Y H:i')
                                    ->reactive(),
                                
                                DateTimePicker::make('end_at')
                                    ->label('Thời gian kết thúc')
                                    ->seconds(false)
                                    ->displayFormat('d/m/Y H:i')
                                    ->reactive(),
                            ]),
                        
                        Grid::make(3)
                            ->schema([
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
                                    ->default('pending')
                                    ->reactive(),
                                
                                TextInput::make('total_play_time_minutes')
                                    ->label('Tổng thời gian (phút)')
                                    ->numeric()
                                    ->disabled()
                                    ->dehydrated(),
                                
                                TextInput::make('total_paid')
                                    ->label('Tổng tiền (VND)')
                                    ->numeric()
                                    ->disabled()
                                    ->dehydrated()
                                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', '.') : '0'),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}
