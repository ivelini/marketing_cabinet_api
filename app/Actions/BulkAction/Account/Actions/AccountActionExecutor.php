<?php

namespace App\Actions\BulkAction\Account\Actions;

use App\Actions\BulkAction\Account\AccountAction;
use App\Enums\Account\AccountActionEnum;

class AccountActionExecutor
{
    public function resolve(AccountActionEnum $action): AccountAction
    {
        return match ($action) {
            AccountActionEnum::AssignManager => new AccountAssignManagerAction(),
            AccountActionEnum::AssignSubstitute => new AccountAssignSubstituteAction(),
            AccountActionEnum::ClearSubstitute => new AccountClearSubstituteAction(),
            AccountActionEnum::DisableAccount => new AccountDisableAction(),
        };
    }

}
