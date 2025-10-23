<?php

namespace App\Filament\Resources\PriceRates\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use App\Models\TableType;

class PriceRatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('table_type')
                    ->label('Loại bàn')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'standard' => 'Bàn thường',
                        'vip' => 'Bàn VIP',
                        default => $state,
                    })
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('price_per_hour')
                    ->label('Giá/giờ')
                    ->money('VND')
                    ->sortable(),
                
                TextColumn::make('price_per_minute')
                    ->label('Giá/phút')
                    ->money('VND')
                    ->sortable(),
                
                IconColumn::make('active')
                    ->label('Trạng thái')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                
                TextColumn::make('created_at')
                    ->label('Ngày tạo')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('table_type')
                    ->label('Loại bàn')
                    ->options([
                        'standard' => 'Bàn thường',
                        'vip' => 'Bàn VIP',
                    ]),
                
                TernaryFilter::make('active')
                    ->label('Trạng thái')
                    ->placeholder('Tất cả')
                    ->trueLabel('Đang hoạt động')
                    ->falseLabel('Không hoạt động'),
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
