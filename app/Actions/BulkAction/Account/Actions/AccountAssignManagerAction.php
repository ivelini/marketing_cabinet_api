<?php

namespace App\Actions\BulkAction\Account\Actions;

use App\Actions\BulkAction\Account\AccountAction;
use App\Actions\BulkAction\Account\AccountActionDto;
use App\Models\Account;

class AccountAssignManagerAction implements AccountAction
{
    public function handle(AccountActionDto $actionDto): void
    {
        Account::query()
            ->whereIn('id', $actionDto->accountIds)
            ->update([
                'manager_id' => $actionDto->managerId,
            ]);
    }
}
