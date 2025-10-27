<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        if (isset($data['password_confirmation'])) {
            unset($data['password_confirmation']);
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $record = $this->record;

        if (request()->has('roles')) {
            $roles = request()->input('roles', []);
            $record->syncRoles($roles);
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
