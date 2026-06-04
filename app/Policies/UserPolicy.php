<?php

namespace App\Policies;

use App\Authorization\User\UserHeadManageAuthorization;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function headManage(User $user, User $manager): Response
    {
        return new UserHeadManageAuthorization($user)->handle($manager);
    }
}
