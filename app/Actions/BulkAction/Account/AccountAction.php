<?php

namespace App\Actions\BulkAction\Account;

interface AccountAction
{
    public function handle(AccountActionDto $actionDto): void;
}
