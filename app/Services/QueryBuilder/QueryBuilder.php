<?php

namespace App\Services\QueryBuilder;

use Illuminate\Database\Eloquent\Builder;

class QueryBuilder
{
    public function __construct(private Builder $query)
    {
    }

    public function apply(ItemBuilder $itemBuilder): self
    {
        $this->query = $itemBuilder->apply($this->query);
        return $this;
    }

    public function getQuery(): Builder
    {
        return $this->query;
    }
}
