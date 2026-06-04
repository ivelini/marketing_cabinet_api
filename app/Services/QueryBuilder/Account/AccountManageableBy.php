<?php

namespace App\Services\QueryBuilder\Account;

use App\Models\User;
use App\Services\QueryBuilder\ItemBuilder;
use Illuminate\Database\Eloquent\Builder;

class AccountManageableBy extends ItemBuilder
{
    protected function builder(Builder $query): Builder
    {
        /**@var User $user*/
        $user = $this->values;

        if ($user->is_head_of_department) {
            return $query;
        }

        if ($user->is_team_leader) {
            return $this->buildWithTeamLeader($query);
        }

        return $this->buildWithManager($query);
    }

    private function buildWithTeamLeader(Builder $query): Builder
    {
        $managerIds = User::query()
            ->where('user_id', $this->values->id)
            ->pluck('id');

        return $query
            ->whereIn('accounts.manager_id', $managerIds)
            ->orWhereIn('accounts.substitute_id', $managerIds)
            ->orWhereNull('accounts.manager_id');

    }

    private function buildWithManager(Builder $query): Builder
    {
        return $query
            ->where('accounts.manager_id', $this->values->id);
    }
}
