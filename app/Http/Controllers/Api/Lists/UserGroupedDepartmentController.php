<?php

namespace App\Http\Controllers\Api\Lists;

use App\Http\Controllers\Api\User\Traits\HasGroupedUsers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Resources\Json\JsonResource;

class UserGroupedDepartmentController extends Controller
{
    use HasGroupedUsers;

    public function __invoke(): JsonResource
    {
        return JsonResource::make([
            $this->getGroupedTeamLeaderUsers()
        ]);
    }
}
