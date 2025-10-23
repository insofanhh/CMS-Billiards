<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Actions\Action;
use Filament\Support\Enums\Alignment;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_code')
                    ->label('Mã đơn hàng')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('table.name')
                    ->label('Bàn')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('priceRate.tableType.name')
                    ->label('Loại bàn')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('total_play_time_minutes')
                    ->label('Thời gian chơi')
                    ->formatStateUsing(function ($state) {
                        if (!$state) return '-';
                        $hours = floor($state / 60);
                        $minutes = $state % 60;
                        return $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";
                    })
                    ->sortable(),
                
                TextColumn::make('total_before_discount')
                    ->label('Tổng trước giảm giá')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', '.') . ' VND' : '-')
                    ->sortable(),
                
                TextColumn::make('total_discount')
                    ->label('Giảm giá')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', '.') . ' VND' : '-')
                    ->sortable(),
                
                TextColumn::make('total_paid')
                    ->label('Tổng thanh toán')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 0, ',', '.') . ' VND' : '-')
                    ->weight('bold')
                    ->color('success')
                    ->sortable(),
                
                BadgeColumn::make('orderStatus.name')
                    ->label('Trạng thái')
                    ->color(function ($record) {
                        if (!$record->orderStatus) return 'gray';
                        
                        return match($record->orderStatus->color) {
                            '#6b7280' => 'gray',
                            '#3b82f6' => 'info',
                            '#f59e0b' => 'warning',
                            '#10b981' => 'success',
                            '#ef4444' => 'danger',
                            default => 'gray'
                        };
                    })
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->label('Ngày tạo')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('order_status_id')
                    ->label('Trạng thái')
                    ->relationship('orderStatus', 'name')
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
                
                Action::make('confirm_order')
                    ->label('Xác nhận đơn')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Xác nhận đơn hàng')
                    ->modalDescription('Xác nhận đơn hàng này để khách hàng có thể bắt đầu chơi?')
                    ->modalSubmitActionLabel('Xác nhận')
                    ->visible(function ($record) {
                        return $record->orderStatus && 
                               $record->orderStatus->name === 'Chờ xử lý';
                    })
                    ->action(function ($record) {
                        $confirmedStatus = \App\Models\OrderStatus::where('name', 'Đã xác nhận')->first();
                        if ($confirmedStatus) {
                            $record->order_status_id = $confirmedStatus->id;
                            $record->save();
                            
                            // Log để debug
                            \Log::info("Đã xác nhận đơn hàng {$record->order_code}, trạng thái: {$record->orderStatus->name}");
                        }
                        
                        Notification::make()
                            ->title('Đã xác nhận đơn hàng')
                            ->body("Đơn hàng {$record->order_code} đã được xác nhận.")
                            ->success()
                            ->send();
                    }),
                
                Action::make('start_playing')
                    ->label('Bắt đầu chơi')
                    ->icon('heroicon-o-play')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Bắt đầu chơi')
                    ->modalDescription('Xác nhận bắt đầu chơi cho đơn hàng này?')
                    ->modalSubmitActionLabel('Bắt đầu')
                    ->visible(function ($record) {
                        return $record->orderStatus && 
                               in_array($record->orderStatus->name, ['Chờ xử lý', 'Đã xác nhận']);
                    })
                    ->action(function ($record) {
                        $record->startPlaying();
                        
                        Notification::make()
                            ->title('Đã bắt đầu chơi')
                            ->body("Đơn hàng {$record->order_code} đã bắt đầu chơi.")
                            ->success()
                            ->send();
                    }),
                
                Action::make('finish_playing')
                    ->label('Kết thúc chơi')
                    ->icon('heroicon-o-stop')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading('Kết thúc chơi')
                    ->modalDescription('Xác nhận kết thúc chơi cho đơn hàng này? Hệ thống sẽ tự động tính toán tổng tiền.')
                    ->modalSubmitActionLabel('Kết thúc')
                    ->visible(function ($record) {
                        return $record->orderStatus && 
                               $record->orderStatus->name === 'Đang chơi';
                    })
                    ->action(function ($record) {
                        $record->finishPlaying();
                        
                        Notification::make()
                            ->title('Đã kết thúc chơi')
                            ->body("Đơn hàng {$record->order_code} đã hoàn thành. Tổng tiền: " . number_format($record->total_paid, 0, ',', '.') . ' VND')
                            ->success()
                            ->send();
                    }),
                
                Action::make('cancel_order')
                    ->label('Hủy đơn')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Hủy đơn hàng')
                    ->modalDescription('Bạn có chắc chắn muốn hủy đơn hàng này? Hành động này không thể hoàn tác.')
                    ->modalSubmitActionLabel('Hủy đơn')
                    ->visible(function ($record) {
                        return $record->orderStatus && 
                               !in_array($record->orderStatus->name, ['Hoàn thành', 'Đã hủy']);
                    })
                    ->action(function ($record) {
                        $cancelledStatus = \App\Models\OrderStatus::where('name', 'Đã hủy')->first();
                        if ($cancelledStatus) {
                            $record->order_status_id = $cancelledStatus->id;
                            $record->status = 'cancelled';
                            $record->save();
                            
                            // Log để debug
                            \Log::info("Đã hủy đơn hàng {$record->order_code}, trạng thái: {$record->orderStatus->name}");
                        }
                        
                        Notification::make()
                            ->title('Đã hủy đơn hàng')
                            ->body("Đơn hàng {$record->order_code} đã được hủy.")
                            ->warning()
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
