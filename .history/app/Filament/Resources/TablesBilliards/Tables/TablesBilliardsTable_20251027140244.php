<?php

namespace App\Filament\Resources\TablesBilliards\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use App\Models\TableStatus;
use App\Models\TableType;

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
                
                TextColumn::make('typeTable.name')
                    ->label('Loại bàn')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('seats')
                    ->label('Số ghế')
                    ->sortable()
                    ->alignCenter(),
                
                TextColumn::make('qr_status')
                    ->label('QR Code')
                    ->state(function ($record) {
                        return $record->qr_code ? 'Có QR' : 'Chưa có QR';
                    })
                    ->badge()
                    ->color(function ($record) {
                        return $record->qr_code ? 'success' : 'warning';
                    }),
                
                BadgeColumn::make('status.name')
                    ->label('Trạng thái')
                    ->color(function ($record) {
                        if (!$record->status) return 'gray';
                        
                        return match($record->status->color) {
                            '#10b981' => 'success',
                            '#ef4444' => 'danger', 
                            '#f59e0b' => 'warning',
                            '#6b7280' => 'gray',
                            default => 'gray'
                        };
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
                SelectFilter::make('table_type_id')
                    ->label('Loại bàn')
                    ->relationship('typeTable', 'name')
                    ->preload(),
                
                SelectFilter::make('status_id')
                    ->label('Trạng thái')
                    ->relationship('status', 'name')
                    ->preload(),
            ])
            ->recordActions([
                Action::make('view_qr')
                    ->label('Xem QR')
                    ->icon('heroicon-o-qr-code')
                    ->color('info')
                    ->visible(fn ($record) => $record->qr_code !== null)
                    ->modalHeading(fn ($record) => 'Mã QR - ' . $record->name)
                    ->modalContent(fn ($record) => view('filament.modals.qr-code-modal', ['table' => $record]))
                    ->modalActions([]),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
