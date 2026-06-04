<?php

use App\Jobs\SendTransactionsJob;
use App\Jobs\SyncAccountsJob;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new SendTransactionsJob())->everyMinute();
Schedule::job(new SyncAccountsJob())->hourly();
