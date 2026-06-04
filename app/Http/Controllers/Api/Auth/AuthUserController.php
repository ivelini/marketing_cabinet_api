<?php

namespace App\Http\Controllers\Api\Auth;

use App\Enums\NotificationStatusEnum;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthUserController
{
    public function __invoke(): JsonResource
    {
        $user = auth()->user();

        return UserResource::make($user)
            ->additional(['meta' => [
                'unread_notifications_count' => $user->notifications()
                    ->where('status', NotificationStatusEnum::New->value)
                    ->count(),
            ]]);
    }
}
