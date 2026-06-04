<?php

namespace App\Http\Controllers\Api\Account;

use App\Actions\BulkAction\Account\Authorized\AccountAuthorizedExecutor;
use App\Actions\BulkAction\Account\AccountActionDto;
use App\Actions\BulkAction\Account\Actions\AccountActionExecutor;
use App\Enums\Account\AccountActionEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Account\AccountBulkRequest;
use App\Http\Resources\Account\AccountResource;
use App\Models\Account;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountBulkActionController extends Controller
{
    public function __invoke(
        AccountBulkRequest $request,
        AccountActionExecutor $actionExecutor,
        AccountAuthorizedExecutor $authorizedExecutor
    ): JsonResource {
        $data = $request->validated();
        $action = AccountActionEnum::from($data['action']);
        $actionDto = new AccountActionDto(
            accountIds: $data['account_ids'],
            managerId: $data['manager_id'] ?? null,
            substituteId: $data['substitute_id'] ?? null,
            substituteStartAt: $data['substitute_start_at'] ?? null,
            substituteEndAt: $data['substitute_end_at'] ?? null,
        );

        $authorizedExecutor
            ->resolve($action)
            ->handle($actionDto);

        $actionExecutor
            ->resolve($action)
            ->handle($actionDto);

        return AccountResource::collection(
            Account::query()
                ->with(['manager.teamLeader', 'substitute'])
                ->whereIn('id', $data['account_ids'])
                ->get()
        );
    }
}
