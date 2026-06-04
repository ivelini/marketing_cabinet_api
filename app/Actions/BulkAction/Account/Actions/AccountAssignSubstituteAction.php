<?php

namespace App\Actions\BulkAction\Account\Actions;

use App\Actions\BulkAction\Account\AccountAction;
use App\Actions\BulkAction\Account\AccountActionDto;
use App\Models\Account;
use Carbon\Carbon;

class AccountAssignSubstituteAction implements AccountAction
{
    public function handle(AccountActionDto $actionDto): void
    {
        Account::query()
            ->whereIn('id', $actionDto->accountIds)
            ->update([
                'substitute_id' => $actionDto->substituteId,
                'substitute_start_at' => $actionDto->substituteStartAt,
                'substitute_end_at' => Carbon::parse($actionDto->substituteEndAt)->endOfDay(),
            ]);
    }
}
