<?php

namespace App\Services\QueryBuilder\Account\Filter;

use App\Services\QueryBuilder\ItemBuilder;
use Illuminate\Database\Eloquent\Builder;

class AccountFilterStatus extends ItemBuilder
{
    protected function builder(Builder $query): Builder
    {
        return $query->whereIn('accounts.status', $this->toArray($this->values));
    }
}
