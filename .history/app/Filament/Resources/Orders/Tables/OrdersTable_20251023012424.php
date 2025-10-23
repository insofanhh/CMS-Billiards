<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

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
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('total_before_discount')
                    ->label('Tổng trước giảm giá')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('total_discount')
                    ->label('Tổng giảm giá')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('total_paid')
                    ->label('Tổng thanh toán')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('status')
                    ->label('Trạng thái')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Chờ xử lý',
                        'confirmed' => 'Đã xác nhận',
                        'in_progress' => 'Đang chơi',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'in_progress' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->label('Ngày tạo')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Trạng thái')
                    ->options([
                        'pending' => 'Chờ xử lý',
                        'confirmed' => 'Đã xác nhận',
                        'in_progress' => 'Đang chơi',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
