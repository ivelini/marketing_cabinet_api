<?php

namespace App\Services\QueryBuilder\Account\Filter;

use App\Services\QueryBuilder\ItemBuilder;
use Illuminate\Database\Eloquent\Builder;

class AccountFilterManager extends ItemBuilder
{
    protected function builder(Builder $query): Builder
    {
        return $query->whereIn('accounts.manager_id', $this->toArray($this->values));
    }
}
