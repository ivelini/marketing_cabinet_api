<?php

namespace App\Services\QueryBuilder\Account\Filter;

use App\Services\QueryBuilder\ItemBuilder;
use Illuminate\Database\Eloquent\Builder;

class AccountFilterAccount extends ItemBuilder
{
    protected function builder(Builder $query): Builder
    {
        return $query->whereIn('accounts.id', $this->toArray($this->values));
    }
}
