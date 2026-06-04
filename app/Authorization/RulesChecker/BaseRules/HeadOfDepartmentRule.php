<?php

namespace App\Authorization\RulesChecker\BaseRules;

use App\Authorization\RulesChecker\AuthorizeRule;
use App\Enums\RoleEnum;

class HeadOfDepartmentRule extends AuthorizeRule
{
    public function authorize(): bool
    {
        return $this->user->hasRole(RoleEnum::HeadOfDepartment->value);
    }
}
