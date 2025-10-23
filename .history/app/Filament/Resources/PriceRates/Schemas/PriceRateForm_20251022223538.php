<?php

namespace App\Filament\Resources\PriceRates\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PriceRateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('table_type')
                    ->label('Loại bàn')
                    ->required()
                    ->options([
                        'standard' => 'Bàn thường',
                        'vip' => 'Bàn VIP',
                    ]),
                
                TextInput::make('price_per_hour')
                    ->label('Giá theo giờ')
                    ->required()
                    ->numeric()
                    ->prefix('₫')
                    ->step(0.01),
                
                TextInput::make('price_per_minute')
                    ->label('Giá theo phút')
                    ->required()
                    ->numeric()
                    ->prefix('₫')
                    ->step(0.01),
                
                Toggle::make('active')
                    ->label('Kích hoạt')
                    ->default(true),
            ]);
    }
}
