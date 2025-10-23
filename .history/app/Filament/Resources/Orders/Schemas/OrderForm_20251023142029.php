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
                    ->options(function () {
                        // Chỉ hiển thị bàn có trạng thái "Trống" khi tạo mới
                        $availableStatus = \App\Models\TableStatus::where('name', 'Trống')->first();
                        if (!$availableStatus) {
                            return [];
                        }
                        
                        return \App\Models\TablesBilliard::where('status_id', $availableStatus->id)
                            ->with(['typeTable', 'status'])
                            ->get()
                            ->mapWithKeys(function ($table) {
                                $label = $table->name . ' (' . $table->code . ') - ' . $table->typeTable?->name . ' - ' . $table->status?->name;
                                return [$table->id => $label];
                            });
                    })
                    ->required()
                    ->searchable()
                    ->helperText('Chỉ hiển thị các bàn đang trống'),
                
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

    public static function configureForEdit(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('table_id')
                    ->label('Chọn bàn')
                    ->options(function ($record = null) {
                        $availableStatus = \App\Models\TableStatus::where('name', 'Trống')->first();
                        if (!$availableStatus) {
                            return [];
                        }
                        
                        $query = \App\Models\TablesBilliard::where('status_id', $availableStatus->id);
                        
                        // Thêm bàn hiện tại vào danh sách nếu đang edit
                        if ($record && $record->table_id) {
                            $query->orWhere('id', $record->table_id);
                        }
                        
                        return $query->with(['typeTable', 'status'])
                            ->get()
                            ->mapWithKeys(function ($table) use ($record) {
                                $statusLabel = $table->status?->name;
                                
                                // Đánh dấu bàn hiện tại
                                if ($record && $record->table_id === $table->id) {
                                    $statusLabel .= ' (Bàn hiện tại)';
                                }
                                
                                $label = $table->name . ' (' . $table->code . ') - ' . $table->typeTable?->name . ' - ' . $statusLabel;
                                return [$table->id => $label];
                            });
                    })
                    ->required()
                    ->searchable()
                    ->helperText('Có thể chọn bàn trống hoặc giữ nguyên bàn hiện tại')
                    ->disabled(function ($record = null) {
                        // Vô hiệu hóa thay đổi bàn khi đơn hàng đang chơi
                        return $record && $record->status === 'in_progress';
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
                                $unitPrice = $get('unit_price') ?: 0;
                                $set('total_price', $unitPrice * ($state ?: 1));
                            }),
                        
                        TextInput::make('unit_price')
                            ->label('Đơn giá (VND)')
                            ->numeric()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $qty = $get('qty') ?: 1;
                                $set('total_price', ($state ?: 0) * $qty);
                            }),
                        
                        TextInput::make('total_price')
                            ->label('Thành tiền (VND)')
                            ->numeric()
                            ->required()
                            ->disabled(),
                    ])
                    ->collapsible()
                    ->defaultItems(0)
                    ->addActionLabel('Thêm dịch vụ')
                    ->columns(4),
            ]);
    }
}
