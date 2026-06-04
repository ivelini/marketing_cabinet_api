<?php

namespace App\Policies;

use App\Authorization\Account\AccountChangeStatusAuthorization;
use App\Authorization\Account\AccountUpdateAuthorization;
use App\Models\Account;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class AccountPolicy
{
    public function update(User $user, Account $account): Response
    {
        return new AccountUpdateAuthorization($user)->handle($account);
    }

    public function changeStatus(User $user, Account $account): Response
    {
        return new AccountChangeStatusAuthorization($user)->handle($account);
    }
}
