<?php

namespace App\Authorization\Account;

use App\Authorization\Account\Rules\AccountManagerRule;
use App\Authorization\Account\Rules\AccountTeamLeaderRule;
use App\Authorization\RulesChecker\BaseRules\HeadOfDepartmentRule;
use App\Authorization\RulesChecker\RulesChecker;
use App\Models\Account;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AccountUpdateAuthorization
{
    public function __construct(protected User $user)
    {
    }

    public function handle(Account $account): Response
    {
        $rules = [
            new HeadOfDepartmentRule($this->user),
            new AccountTeamLeaderRule($this->user)->for($account),
            new AccountManagerRule($this->user)->for($account),
        ];

        $isAuthorize = new RulesChecker($rules)
            ->authorize();

        if ($isAuthorize) {
            return Response::allow();
        }

        return Response::deny($this->getMessage($account));
    }

    protected function getMessage(Account $account): string
    {
        return __('authorized.account.update', [
            'user' => "{$this->user->name} (ID: {$this->user->id})",
            'account' => "{$account->login} (ID: {$account->id})"
        ]);
    }
}
