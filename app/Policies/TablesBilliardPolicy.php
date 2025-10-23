<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\TablesBilliard;
use Illuminate\Auth\Access\HandlesAuthorization;

class TablesBilliardPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:TablesBilliard');
    }

    public function view(AuthUser $authUser, TablesBilliard $tablesBilliard): bool
    {
        return $authUser->can('View:TablesBilliard');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:TablesBilliard');
    }

    public function update(AuthUser $authUser, TablesBilliard $tablesBilliard): bool
    {
        return $authUser->can('Update:TablesBilliard');
    }

    public function delete(AuthUser $authUser, TablesBilliard $tablesBilliard): bool
    {
        return $authUser->can('Delete:TablesBilliard');
    }

    public function restore(AuthUser $authUser, TablesBilliard $tablesBilliard): bool
    {
        return $authUser->can('Restore:TablesBilliard');
    }

    public function forceDelete(AuthUser $authUser, TablesBilliard $tablesBilliard): bool
    {
        return $authUser->can('ForceDelete:TablesBilliard');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:TablesBilliard');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:TablesBilliard');
    }

    public function replicate(AuthUser $authUser, TablesBilliard $tablesBilliard): bool
    {
        return $authUser->can('Replicate:TablesBilliard');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:TablesBilliard');
    }

}