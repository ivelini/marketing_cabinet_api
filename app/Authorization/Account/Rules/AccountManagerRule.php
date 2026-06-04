<?php

namespace App\Authorization\Account\Rules;

use App\Authorization\RulesChecker\AuthorizeRule;

class AccountManagerRule extends AuthorizeRule
{
    public function authorize(): bool
    {
        return $this->model->manager_id === $this->user->id;
    }
}
