<?php

namespace App\Actions\IndexFilters\Traits;

use App\Models\Account;

trait HasAccounts
{
    private function getAccounts(): array
    {
        return Account::query()
            ->select(['id as value', 'login as label'])
            ->orderBy('login')
            ->get()
            ->toArray();
    }

}
