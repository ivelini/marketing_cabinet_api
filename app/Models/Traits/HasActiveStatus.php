<?php

namespace App\Models\Traits;

use App\Enums\ActiveStatusEnum;
use Illuminate\Database\Eloquent\Builder;

trait HasActiveStatus
{
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', ActiveStatusEnum::Enabled->value);
    }
}
