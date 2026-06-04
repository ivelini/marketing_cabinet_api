<?php

namespace App\Services\QueryBuilder\Account\Direction;

use App\Services\QueryBuilder\ItemBuilder;
use Illuminate\Database\Eloquent\Builder;

class AccountSortAccount extends ItemBuilder
{
    protected function builder(Builder $query): Builder
    {
        return $query
            ->select('accounts.*')
            ->orderBy('accounts.login', $this->values);
    }
}
