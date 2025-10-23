<?php

namespace App\Filament\Resources\TablesBilliards\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use App\Models\TableStatus;

class TablesBilliardsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Mã bàn')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('name')
                    ->label('Tên bàn')
                    ->searchable()
                    ->sortable(),
                
                BadgeColumn::make('type')
                    ->label('Loại bàn')
                    ->colors([
                        'primary' => 'carom',
                        'success' => 'pool',
                        'warning' => 'snooker',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'carom' => 'Carom',
                        'pool' => 'Pool',
                        'snooker' => 'Snooker',
                    }),
                
                TextColumn::make('seats')
                    ->label('Số ghế')
                    ->sortable()
                    ->alignCenter(),
                
                TextColumn::make('qr_code')
                    ->label('Mã QR')
                    ->limit(20)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 20 ? $state : null;
                    }),
                
                BadgeColumn::make('status')
                    ->label('Trạng thái')
                    ->colors([
                        'success' => 'available',
                        'danger' => 'occupied',
                        'warning' => 'maintenance',
                        'info' => 'reserved',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'available' => 'Có sẵn',
                        'occupied' => 'Đang sử dụng',
                        'maintenance' => 'Bảo trì',
                        'reserved' => 'Đã đặt',
                    }),
                
                TextColumn::make('location')
                    ->label('Vị trí')
                    ->limit(30)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 30 ? $state : null;
                    }),
                
                TextColumn::make('created_at')
                    ->label('Ngày tạo')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('updated_at')
                    ->label('Cập nhật')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Loại bàn')
                    ->options([
                        'carom' => 'Carom',
                        'pool' => 'Pool',
                        'snooker' => 'Snooker',
                    ]),
                
                SelectFilter::make('status')
                    ->label('Trạng thái')
                    ->options([
                        'available' => 'Có sẵn',
                        'occupied' => 'Đang sử dụng',
                        'maintenance' => 'Bảo trì',
                        'reserved' => 'Đã đặt',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
