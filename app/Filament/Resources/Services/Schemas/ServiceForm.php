<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Tên dịch vụ')
                    ->required()
                    ->maxLength(255),
                
                Textarea::make('description')
                    ->label('Mô tả')
                    ->rows(3)
                    ->columnSpanFull(),
                
                TextInput::make('price')
                    ->label('Giá')
                    ->required()
                    ->numeric()
                    ->prefix('₫')
                    ->step(0.01),
                
                Select::make('charge_type')
                    ->label('Loại tính phí')
                    ->required()
                    ->options([
                        'per_unit' => 'Theo đơn vị',
                        'one_time' => 'Một lần',
                    ]),
                
                Toggle::make('active')
                    ->label('Kích hoạt')
                    ->default(true),
            ]);
    }
}
