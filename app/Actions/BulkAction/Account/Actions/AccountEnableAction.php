<?php

namespace App\Actions\BulkAction\Account\Actions;

use App\Actions\BulkAction\Account\AccountAction;
use App\Actions\BulkAction\Account\AccountActionDto;
use App\Enums\ActiveStatusEnum;
use App\Models\Account;

class AccountEnableAction implements AccountAction
{
    public function handle(AccountActionDto $actionDto): void
    {
        Account::query()
            ->whereIn('id', $actionDto->accountIds)
            ->update([
                'status' => ActiveStatusEnum::Enabled->value
            ]);
    }
}
