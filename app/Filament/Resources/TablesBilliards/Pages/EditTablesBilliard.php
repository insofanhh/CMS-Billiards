<?php

namespace App\Filament\Resources\TablesBilliards\Pages;

use App\Filament\Resources\TablesBilliards\TablesBilliardResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTablesBilliard extends EditRecord
{
    protected static string $resource = TablesBilliardResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
