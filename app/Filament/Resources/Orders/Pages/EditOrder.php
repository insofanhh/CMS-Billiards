<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            \Filament\Forms\Components\Select::make('table_id')
                ->label('Chọn bàn')
                ->options(function () {
                    $availableStatus = \App\Models\TableStatus::where('name', 'Trống')->first();
                    if (!$availableStatus) {
                        return [];
                    }
                    
                    $query = \App\Models\TablesBilliard::where('status_id', $availableStatus->id);
                    
                    // Thêm bàn hiện tại vào danh sách
                    if ($this->record && $this->record->table_id) {
                        $query->orWhere('id', $this->record->table_id);
                    }
                    
                    return $query->with(['typeTable', 'status'])
                        ->get()
                        ->mapWithKeys(function ($table) {
                            $statusLabel = $table->status?->name;
                            
                            // Đánh dấu bàn hiện tại
                            if ($this->record && $this->record->table_id === $table->id) {
                                $statusLabel .= ' (Bàn hiện tại)';
                            }
                            
                            $label = $table->name . ' (' . $table->code . ') - ' . $table->typeTable?->name . ' - ' . $statusLabel;
                            return [$table->id => $label];
                        });
                })
                ->required()
                ->searchable()
                ->helperText('Có thể chọn bàn trống hoặc giữ nguyên bàn hiện tại')
                ->disabled(fn () => $this->record && $this->record->status === 'in_progress'),
            
            \Filament\Forms\Components\Select::make('user_id')
                ->label('Khách hàng')
                ->relationship('user', 'name')
                ->required()
                ->searchable()
                ->preload(),
            
            \Filament\Forms\Components\Select::make('price_rate_id')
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
            
            \Filament\Forms\Components\Repeater::make('order_items')
                ->label('Dịch vụ bổ sung')
                ->schema([
                    \Filament\Forms\Components\Select::make('service_id')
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
                    
                    \Filament\Forms\Components\TextInput::make('qty')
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
                    
                    \Filament\Forms\Components\TextInput::make('unit_price')
                        ->label('Đơn giá (VND)')
                        ->numeric()
                        ->disabled()
                        ->dehydrated(),
                    
                    \Filament\Forms\Components\TextInput::make('total_price')
                        ->label('Thành tiền (VND)')
                        ->numeric()
                        ->disabled()
                        ->dehydrated(),
                ])
                ->collapsible()
                ->defaultItems(0)
                ->addActionLabel('Thêm dịch vụ')
                ->columns(4),

            \Filament\Forms\Components\DateTimePicker::make('start_at')
                ->label('Thời gian bắt đầu')
                ->seconds(false)
                ->disabled(fn () => $this->record && $this->record->status === 'in_progress'),

            \Filament\Forms\Components\DateTimePicker::make('end_at')
                ->label('Thời gian kết thúc')
                ->seconds(false)
                ->disabled(fn () => $this->record && $this->record->status !== 'completed'),

            \Filament\Forms\Components\Select::make('order_status_id')
                ->label('Trạng thái')
                ->relationship('orderStatus', 'name')
                ->preload()
                ->required()
                ->disabled(fn () => $this->record && in_array($this->record->status, ['in_progress', 'completed'])),

            \Filament\Forms\Components\TextInput::make('total_play_time_minutes')
                ->label('Tổng thời gian (phút)')
                ->numeric()
                ->disabled()
                ->visible(fn () => $this->record && $this->record->total_play_time_minutes > 0),

            \Filament\Forms\Components\TextInput::make('total_before_discount')
                ->label('Tổng tiền trước giảm giá (VND)')
                ->numeric()
                ->disabled()
                ->visible(fn () => $this->record && $this->record->total_before_discount > 0)
                ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', '.') : '0'),

            \Filament\Forms\Components\TextInput::make('total_discount')
                ->label('Tổng giảm giá (VND)')
                ->numeric()
                ->disabled()
                ->visible(fn () => $this->record && $this->record->total_discount > 0)
                ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', '.') : '0'),

            \Filament\Forms\Components\TextInput::make('total_paid')
                ->label('Tổng tiền thanh toán (VND)')
                ->numeric()
                ->disabled()
                ->visible(fn () => $this->record && $this->record->total_paid > 0)
                ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', '.') : '0'),

            \Filament\Forms\Components\Textarea::make('notes')
                ->label('Ghi chú')
                ->rows(3),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('start_playing')
                ->label('Bắt đầu chơi')
                ->icon('heroicon-o-play')
                ->color('success')
                ->visible(fn () => $this->record->status === 'pending' || $this->record->status === 'confirmed')
                ->requiresConfirmation()
                ->modalHeading('Bắt đầu thời gian chơi')
                ->modalDescription('Bạn có chắc chắn muốn bắt đầu thời gian chơi cho đơn hàng này?')
                ->action(function () {
                    $this->record->startPlaying();
                    
                    Notification::make()
                        ->title('Đã bắt đầu thời gian chơi')
                        ->success()
                        ->send();
                        
                    $this->refreshFormData([
                        'start_at',
                        'status',
                    ]);
                }),
            
            Action::make('finish_playing')
                ->label('Kết thúc chơi')
                ->icon('heroicon-o-stop')
                ->color('warning')
                ->visible(fn () => $this->record->status === 'in_progress')
                ->requiresConfirmation()
                ->modalHeading('Kết thúc thời gian chơi')
                ->modalDescription('Bạn có chắc chắn muốn kết thúc thời gian chơi? Hệ thống sẽ tự động tính toán tổng tiền.')
                ->action(function () {
                    $this->record->finishPlaying();
                    
                    Notification::make()
                        ->title('Đã kết thúc thời gian chơi')
                        ->body('Tổng tiền: ' . number_format($this->record->total_paid, 0, ',', '.') . ' VND')
                        ->success()
                        ->send();
                        
                    $this->refreshFormData([
                        'end_at',
                        'status',
                        'total_play_time_minutes',
                        'total_paid',
                    ]);
                }),
            
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Xử lý OrderItems từ Repeater
        if (isset($data['order_items']) && is_array($data['order_items'])) {
            // Xóa các OrderItems cũ
            $this->record->orderItems()->delete();
            
            // Tạo OrderItems mới
            foreach ($data['order_items'] as $itemData) {
                if (isset($itemData['service_id']) && isset($itemData['qty'])) {
                    try {
                        $this->record->orderItems()->create([
                            'service_id' => $itemData['service_id'],
                            'qty' => $itemData['qty'],
                            'unit_price' => $itemData['unit_price'] ?? 0,
                            'total_price' => $itemData['total_price'] ?? 0,
                        ]);
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Error updating OrderItem: ' . $e->getMessage());
                    }
                }
            }
            
            // Xóa order_items khỏi data để không lưu vào bảng orders
            unset($data['order_items']);
        }
        
        return $data;
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load OrderItems hiện có vào form
        $orderItems = $this->record->orderItems()->with('service')->get();
        
        $data['order_items'] = $orderItems->map(function ($item) {
            return [
                'service_id' => $item->service_id,
                'qty' => $item->qty,
                'unit_price' => $item->unit_price,
                'total_price' => $item->total_price,
            ];
        })->toArray();
        
        return $data;
    }
}
