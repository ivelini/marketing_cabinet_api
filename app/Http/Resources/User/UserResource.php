<?php

namespace App\Http\Resources\User;

use App\Enums\RoleEnum;
use App\Http\Resources\ConvertActiveStatus;
use App\Http\Resources\NotificationResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
class UserResource extends JsonResource
{
    use ConvertActiveStatus;


    public function toArray(Request $request): array
    {
        $roleName = $this->roles()->first()->name;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'status' => $this->convertActiveStatus($this->status),
            'email' => $this->email,
            'role' => RoleEnum::from($roleName)->options(),
            'notifications' => NotificationResource::collection($this->whenLoaded('notifications')),
            'managers' => UserResource::collection($this->whenLoaded('managers')),
            'team_leader' => UserResource::make($this->whenLoaded('teamLeader')),
        ];
    }
}
