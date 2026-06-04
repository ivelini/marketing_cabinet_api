<?php

namespace App\Services\QueryBuilder;

use Illuminate\Database\Eloquent\Builder;

abstract class ItemBuilder
{
    public function __construct(protected mixed $values)
    {
    }

    public function apply(Builder $query): Builder
    {
        if ($this->values == null) {
            return $query;
        }

        return $this->builder($query);
    }

    abstract protected function builder(Builder $query): Builder;

    protected function toArray(mixed $columns): array
    {
        if (gettype($columns) != 'array') {
            $columns = [$columns];
        }

        return $columns;
    }
}
