<?php

namespace App\Http\Controllers\Api\User\Traits;

use App\Enums\RoleEnum;
use App\Http\Resources\User\UserResource;
use App\Models\User;

trait HasGroupedUsers
{
    private function getGroupedTeamLeaderUsers(): array
    {
        return [
            'head_of_department' => UserResource::make(
                User::query()
                    ->role(RoleEnum::HeadOfDepartment->value)
                    ->first()
            ),
            'team_leaders' => UserResource::collection(
                User::query()
                    ->role(RoleEnum::TeamLeader->value)
                    ->with(['managers' => fn ($query) => $query->orderBy('name')])
                    ->orderBy('name')
                    ->get()
            ),
            'free_managers' => UserResource::collection(
                User::query()
                    ->role(RoleEnum::Manager->value)
                    ->whereNull('user_id')
                    ->orderBy('name')
                    ->get()
            )
        ];
    }

}
