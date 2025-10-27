<?php

namespace App\Filament\Resources\TablesBilliards\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Schema;
use App\Models\TableStatus;
use App\Models\TableType;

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
                
                Select::make('table_type_id')
                    ->label('Loại bàn')
                    ->relationship('typeTable', 'name')
                    ->required()
                    ->preload(),
                
                TextInput::make('seats')
                    ->label('Số ghế')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->maxValue(20),
                
                ViewField::make('qr_code_display')
                    ->label('Mã QR')
                    ->view('filament.forms.qr-code-display')
                    ->visible(fn ($record) => $record !== null),
                
                Select::make('status_id')
                    ->label('Trạng thái')
                    ->relationship('status', 'name')
                    ->required()
                    ->preload(),
                
                Textarea::make('location')
                    ->label('Vị trí')
                    ->maxLength(255)
                    ->rows(3),
            ]);
    }
}
