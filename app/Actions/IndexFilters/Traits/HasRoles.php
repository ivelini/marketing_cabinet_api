<?php

namespace App\Actions\IndexFilters\Traits;

use App\Enums\RoleEnum;
use App\Models\User;

trait HasRoles
{
    private function getUsersByRole(RoleEnum $role): array
    {
        return User::query()
            ->select(['id as value', 'name as label'])
            ->role($role->value)
            ->orderBy('name')
            ->get()
            ->toArray();
    }
}
