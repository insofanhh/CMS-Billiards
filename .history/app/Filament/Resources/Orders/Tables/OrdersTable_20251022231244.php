<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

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
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->label('Ngày tạo')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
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
