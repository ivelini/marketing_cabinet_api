<?php

namespace App\Rules\Period;

use App\Models\Budget;
use Carbon\Carbon;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniquePeriodForAccountRule implements ValidationRule
{
    public function __construct(private int $accountId)
    {
    }
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $startPeriod = Carbon::parse($value)
            ->startOfMonth()
            ->format('Y-m-d');

        $periodExists = Budget::query()
            ->where('account_id', $this->accountId)
            ->where('start_date', '<=', $startPeriod)
            ->where('end_date', '>=', $startPeriod)
            ->exists();

        if ($periodExists) {
            $fail(__('budgets.period_exist'));
        }
    }
}
