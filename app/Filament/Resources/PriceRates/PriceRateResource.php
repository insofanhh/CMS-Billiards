<?php

namespace App\Filament\Resources\PriceRates;

use App\Filament\Resources\PriceRates\Pages\CreatePriceRate;
use App\Filament\Resources\PriceRates\Pages\EditPriceRate;
use App\Filament\Resources\PriceRates\Pages\ListPriceRates;
use App\Filament\Resources\PriceRates\Schemas\PriceRateForm;
use App\Filament\Resources\PriceRates\Tables\PriceRatesTable;
use App\Models\PriceRate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
class PriceRateResource extends Resource
{
    protected static ?string $model = PriceRate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Banknotes;

    protected static ?string $recordTitleAttribute = 'table_type';

    protected static string | UnitEnum | null $navigationGroup = 'Settings';

    public static function getNavigationLabel(): string
    {
        return 'Bảng giá';
    }

    public static function getNavigationGroupLabel(): string
    {
        return 'Cài đặt';
    }

    public static function form(Schema $schema): Schema
    {
        return PriceRateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PriceRatesTable::configure($table);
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
            'index' => ListPriceRates::route('/'),
            'create' => CreatePriceRate::route('/create'),
            'edit' => EditPriceRate::route('/{record}/edit'),
        ];
    }
}
