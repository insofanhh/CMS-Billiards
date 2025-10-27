<?php

namespace App\Filament\Resources\TablesBilliards;

use App\Filament\Resources\TablesBilliards\Pages\CreateTablesBilliard;
use App\Filament\Resources\TablesBilliards\Pages\EditTablesBilliard;
use App\Filament\Resources\TablesBilliards\Pages\ListTablesBilliards;
use App\Filament\Resources\TablesBilliards\Schemas\TablesBilliardForm;
use App\Filament\Resources\TablesBilliards\Tables\TablesBilliardsTable;
use App\Models\TablesBilliard;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TablesBilliardResource extends Resource
{
    protected static ?string $model = TablesBilliard::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::TableCells;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return 'Bàn bi-a';
    }

    public static function form(Schema $schema): Schema
    {
        return TablesBilliardForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TablesBilliardsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTablesBilliards::route('/'),
            'create' => CreateTablesBilliard::route('/create'),
            'edit' => EditTablesBilliard::route('/{record}/edit'),
        ];
    }
}
