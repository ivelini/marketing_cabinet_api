<?php

namespace App\Authorization\Account\Rules;

use App\Authorization\RulesChecker\AuthorizeRule;
use App\Enums\RoleEnum;

class AccountTeamLeaderRule extends AuthorizeRule
{
    public function authorize(): bool
    {
        if ($this->user->hasRole(RoleEnum::TeamLeader->value)) {
            return $this->checkAccountIncludeManageUser();
        }

        return false;
    }

    private function checkAccountIncludeManageUser(): bool
    {
        return $this->model->manager?->teamLeader->id === $this->user->id;
    }
}
