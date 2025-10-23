<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\TableStatus;
use Illuminate\Auth\Access\HandlesAuthorization;

class TableStatusPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:TableStatus');
    }

    public function view(AuthUser $authUser, TableStatus $tableStatus): bool
    {
        return $authUser->can('View:TableStatus');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:TableStatus');
    }

    public function update(AuthUser $authUser, TableStatus $tableStatus): bool
    {
        return $authUser->can('Update:TableStatus');
    }

    public function delete(AuthUser $authUser, TableStatus $tableStatus): bool
    {
        return $authUser->can('Delete:TableStatus');
    }

    public function restore(AuthUser $authUser, TableStatus $tableStatus): bool
    {
        return $authUser->can('Restore:TableStatus');
    }

    public function forceDelete(AuthUser $authUser, TableStatus $tableStatus): bool
    {
        return $authUser->can('ForceDelete:TableStatus');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:TableStatus');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:TableStatus');
    }

    public function replicate(AuthUser $authUser, TableStatus $tableStatus): bool
    {
        return $authUser->can('Replicate:TableStatus');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:TableStatus');
    }

}