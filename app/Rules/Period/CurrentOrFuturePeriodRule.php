<?php

namespace App\Rules\Period;

use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CurrentOrFuturePeriodRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $periodStart = Carbon::parse($value)->startOfMonth();
        $currentPeriodStart = Carbon::now()->startOfMonth();

        if ($periodStart->lt($currentPeriodStart)) {
            $fail(__('budgets.period_lt_current'));
        }
    }
}
