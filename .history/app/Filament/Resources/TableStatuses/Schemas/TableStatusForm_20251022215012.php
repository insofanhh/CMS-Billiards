<?php

namespace App\Filament\Resources\TableStatuses\Schemas;

use Filament\Schemas\Schema;

class TableStatusForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
            ]);
    }
}
