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
        return static::configureForCreate($schema);
    }

    public static function configureForCreate(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('table_id')
                    ->label('Chọn bàn')
                    ->options(function ($livewire = null) {
                        $availableStatus = \App\Models\TableStatus::where('name', 'Trống')->first();
                        if (!$availableStatus) {
                            return [];
                        }
                        
                        $query = \App\Models\TablesBilliard::where('status_id', $availableStatus->id);
                        
                        // Nếu đang edit đơn hàng (có record), thêm bàn hiện tại vào danh sách
                        $currentTableId = null;
                        if ($livewire && property_exists($livewire, 'record') && $livewire->record) {
                            $currentTableId = $livewire->record->table_id;
                            if ($currentTableId) {
                                $query->orWhere('id', $currentTableId);
                            }
                        }
                        
                        return $query->with(['typeTable', 'status'])
                            ->get()
                            ->mapWithKeys(function ($table) use ($currentTableId) {
                                $statusLabel = $table->status?->name;
                                
                                // Đánh dấu bàn hiện tại nếu đang edit
                                if ($currentTableId && $currentTableId === $table->id) {
                                    $statusLabel .= ' (Bàn hiện tại)';
                                }
                                
                                $label = $table->name . ' (' . $table->code . ') - ' . $table->typeTable?->name . ' - ' . $statusLabel;
                                return [$table->id => $label];
                            });
                    })
                    ->required()
                    ->searchable()
                    ->helperText('Hiển thị bàn trống và bàn hiện tại (khi chỉnh sửa)')
                    ->disabled(function ($livewire = null) {
                        // Vô hiệu hóa thay đổi bàn khi đơn hàng đang chơi
                        if ($livewire && property_exists($livewire, 'record') && $livewire->record) {
                            return in_array($livewire->record->status, ['in_progress']);
                        }
                        return false;
                    }),
                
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
                
                Repeater::make('order_items')
                    ->label('Dịch vụ bổ sung')
                    ->schema([
                        Select::make('service_id')
                            ->label('Dịch vụ')
                            ->options(function () {
                                return \App\Models\Service::where('active', true)
                                    ->get()
                                    ->mapWithKeys(function ($service) {
                                        return [$service->id => $service->name . ' - ' . number_format($service->price, 0, ',', '.') . ' VND'];
                                    });
                            })
                            ->required()
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                if ($state) {
                                    $service = \App\Models\Service::find($state);
                                    if ($service) {
                                        $qty = $get('qty') ?: 1;
                                        $set('unit_price', $service->price);
                                        $set('total_price', $service->price * $qty);
                                    }
                                }
                            }),
                        
                        TextInput::make('qty')
                            ->label('Số lượng')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $serviceId = $get('service_id');
                                if ($serviceId && $state) {
                                    $service = \App\Models\Service::find($serviceId);
                                    if ($service) {
                                        $set('unit_price', $service->price);
                                        $set('total_price', $service->price * $state);
                                    }
                                }
                            }),
                        
                        TextInput::make('unit_price')
                            ->label('Đơn giá (VND)')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(),
                        
                        TextInput::make('total_price')
                            ->label('Thành tiền (VND)')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(),
                    ])
                    ->columns(4)
                    ->addActionLabel('Add to chọn dịch vụ bổ sung')
                    ->collapsible()
                    ->cloneable()
                    ->deletable(),
                
                DateTimePicker::make('start_at')
                    ->label('Thời gian bắt đầu')
                    ->seconds(false),
                
                DateTimePicker::make('end_at')
                    ->label('Thời gian kết thúc')
                    ->seconds(false),
                
                Select::make('order_status_id')
                    ->label('Trạng thái')
                    ->relationship('orderStatus', 'name')
                    ->preload()
                    ->required()
                    ->default(function () {
                        return \App\Models\OrderStatus::where('name', 'Chờ xử lý')->first()?->id;
                    }),
                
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
