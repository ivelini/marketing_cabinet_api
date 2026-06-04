<?php

namespace App\Actions\BulkAction\Account\Authorized;

use App\Actions\BulkAction\Account\AccountAction;
use App\Enums\Account\AccountActionEnum;

class AccountAuthorizedExecutor
{
    public function resolve(AccountActionEnum $action): AccountAction
    {
        return match ($action) {
            AccountActionEnum::AssignManager => new AssignManagerAuthorized(),
            AccountActionEnum::AssignSubstitute,
            AccountActionEnum::ClearSubstitute => new AssignSubtituteAuthorized(),
            AccountActionEnum::EnableAccount,
            AccountActionEnum::DisableAccount => new ChangeStatusAccountAuthorized(),
        };
    }
}
