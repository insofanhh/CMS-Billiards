<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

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

    protected function afterSave(): void
    {
        // Đảm bảo Observer được trigger sau khi save
        $this->record->refresh();
        
        // Log để debug
        \Log::info("Đã lưu đơn hàng {$this->record->order_code}, trạng thái hiện tại: {$this->record->orderStatus->name}");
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
