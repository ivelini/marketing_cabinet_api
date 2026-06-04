<?php

namespace App\Http\Controllers\Api\Lists;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserListResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ManagerListController extends Controller
{
    public function __invoke(): JsonResource
    {
        $user = Auth::user();

        return UserListResource::collection(
            User::query()
                ->active()
                ->managers()
                ->when($user->is_team_leader, fn (Builder $query) => $query->where('user_id', $user->id))
                ->orderBy('name')
                ->get()
        );
    }
}
