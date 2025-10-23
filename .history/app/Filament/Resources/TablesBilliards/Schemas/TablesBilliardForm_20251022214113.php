<?php

namespace App\Filament\Resources\TablesBilliards\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use App\Models\TableStatus;

class TablesBilliardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->label('Mã bàn')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true),
                
                TextInput::make('name')
                    ->label('Tên bàn')
                    ->required()
                    ->maxLength(255),
                
                Select::make('type')
                    ->label('Loại bàn')
                    ->options([
                        'carom' => 'Carom',
                        'pool' => 'Pool',
                        'snooker' => 'Snooker',
                    ])
                    ->required(),
                
                TextInput::make('seats')
                    ->label('Số ghế')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->maxValue(20),
                
                TextInput::make('qr_code')
                    ->label('Mã QR')
                    ->maxLength(255),
                
                Select::make('status')
                    ->label('Trạng thái')
                    ->options([
                        'available' => 'Có sẵn',
                        'occupied' => 'Đang sử dụng',
                        'maintenance' => 'Bảo trì',
                        'reserved' => 'Đã đặt',
                    ])
                    ->required()
                    ->default('available'),
                
                Textarea::make('location')
                    ->label('Vị trí')
                    ->maxLength(255)
                    ->rows(3),
            ]);
    }
}
