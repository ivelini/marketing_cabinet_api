<?php

namespace App\Actions\BulkAction\Account\Authorized;

use App\Actions\BulkAction\Account\AccountAction;
use App\Actions\BulkAction\Account\AccountActionDto;
use App\Authorization\Traits\HasAuthorized;
use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AssignSubtituteAuthorized implements AccountAction
{
    use HasAuthorized;

    public function handle(AccountActionDto $actionDto): void
    {
        if (Auth::user()->hasRole(RoleEnum::HeadOfDepartment->value)) {
            return;
        }

        $substitute = User::findOrFail($actionDto->substituteId);
        $this->authorized('head-manage', $substitute);
    }
}
