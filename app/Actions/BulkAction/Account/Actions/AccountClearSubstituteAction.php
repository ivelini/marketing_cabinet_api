<?php

namespace App\Actions\BulkAction\Account\Actions;

use App\Actions\BulkAction\Account\AccountAction;
use App\Actions\BulkAction\Account\AccountActionDto;
use App\Models\Account;

class AccountClearSubstituteAction implements AccountAction
{
    public function handle(AccountActionDto $actionDto): void
    {
        Account::query()
            ->whereIn('id', $actionDto->accountIds)
            ->update([
                'substitute_id' => null,
                'substitute_start_at' => null,
                'substitute_end_at' => null,
            ]);
    }
}
