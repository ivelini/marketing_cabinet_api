<?php

namespace App\Actions\BulkAction\Account\Authorized;

use App\Actions\BulkAction\Account\AccountAction;
use App\Actions\BulkAction\Account\AccountActionDto;
use App\Authorization\Traits\HasAuthorized;
use App\Models\Account;

class ChangeStatusAccountAuthorized implements AccountAction
{
    use HasAuthorized;

    public function handle(AccountActionDto $actionDto): void
    {
        Account::query()
            ->whereIn('id', $actionDto->accountIds)
            ->each(fn (Account $account) => $this->authorized('change-status', $account));
    }
}
