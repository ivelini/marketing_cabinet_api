<?php

namespace App\Http\Controllers\Api\User;

use App\Actions\BulkAction\User\Actions\UserActionExecutor;
use App\Actions\BulkAction\User\Authorized\UserAuthorizedExecutor;
use App\Actions\BulkAction\User\UserActionDto;
use App\Enums\User\UserActionEnum;
use App\Http\Controllers\Api\User\Traits\HasGroupedUsers;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserBulkRequest;
use Illuminate\Http\Resources\Json\JsonResource;

class UserBulkActionController extends Controller
{
    use HasGroupedUsers;

    public function __invoke(
        UserBulkRequest $request,
        UserActionExecutor $actionExecutor,
        UserAuthorizedExecutor  $authorizedExecutor,
    ): JsonResource {
        $data = $request->validated();
        $action = UserActionEnum::from($data['action']);
        $actionDto = new UserActionDto(
            userIds: $data['user_ids'],
            team_lead_id: $data['team_lead_id'] ?? null,
        );

        $authorizedExecutor
            ->resolve($action)
            ->handle($actionDto);

        $actionExecutor->resolve($action)
            ->handle($actionDto);

        return JsonResource::make([
            $this->getGroupedTeamLeaderUsers()
        ]);
    }
}
