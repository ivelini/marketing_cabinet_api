<?php

namespace App\Services\Yandex;

use App\Models\Account;
use Illuminate\Support\Collection;

trait HasAccountClients
{
    private function clientLoginsArray(Account|Collection $accounts): array
    {
        if ($accounts instanceof Account) {
            return [$accounts->login];
        }

        return $accounts->pluck('login')->toArray();
    }

    private function billingIdsArray(Account|Collection $accounts): array
    {
        if ($accounts instanceof Account) {
            return [$accounts->billing_account_id];
        }

        return $accounts->pluck('billing_account_id')->toArray();
    }
}
