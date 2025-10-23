<?php

namespace App\Filament\Resources\TableStatuses\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ColorPicker;
use Filament\Schemas\Schema;

class TableStatusForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Tên trạng thái')
                    ->required()
                    ->maxLength(255),
                
                TextInput::make('description')
                    ->label('Mô tả')
                    ->maxLength(255),
                
                ColorPicker::make('color')
                    ->label('Màu')
                    ->required(),
            ]);
    }
}
