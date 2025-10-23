<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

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
        // Tự động tạo OrderItems khi chọn services
        if (isset($data['services']) && is_array($data['services'])) {
            // Xóa các OrderItems cũ
            $this->record->orderItems()->delete();
            
            // Tạo OrderItems mới
            foreach ($data['services'] as $serviceId) {
                $service = \App\Models\Service::find($serviceId);
                if ($service) {
                    $this->record->orderItems()->create([
                        'service_id' => $service->id,
                        'qty' => 1,
                        'unit_price' => $service->price,
                        'total_price' => $service->price,
                    ]);
                }
            }
        }
        
        return $data;
    }
}
