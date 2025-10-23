<?php

namespace App\Filament\Resources\TablesBilliards\Pages;

use App\Filament\Resources\TablesBilliards\TablesBilliardResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTablesBilliards extends ListRecords
{
    protected static string $resource = TablesBilliardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
