<?php

namespace App\Http\Controllers\Api\Lists;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoleResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Spatie\Permission\Models\Role;

class RoleListController extends Controller
{
    public function __invoke(): JsonResource
    {
        $roles = Role::all();

        return RoleResource::collection($roles);
    }
}
