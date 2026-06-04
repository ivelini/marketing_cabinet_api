<?php

namespace App\Actions\BulkAction\Account\Authorized;

use App\Actions\BulkAction\Account\AccountActionDto;
use Illuminate\Auth\Access\Response;

interface AccountAuthorized
{
    public function handle(AccountActionDto $actionDto): Response;
}
