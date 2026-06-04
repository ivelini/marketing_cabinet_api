<?php

namespace App\Actions\BulkAction\Account\Authorized;

use App\Actions\BulkAction\Account\AccountAction;
use App\Actions\BulkAction\Account\AccountActionDto;
use App\Authorization\Traits\HasAuthorized;
use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AssignManagerAuthorized implements AccountAction
{
    use HasAuthorized;

    public function handle(AccountActionDto $actionDto): void
    {
        if (Auth::user()->hasRole(RoleEnum::HeadOfDepartment->value)) {
            return;
        }

        $manager = User::findOrFail($actionDto->managerId);
        $this->authorized('head-manage', $manager);
    }
}
