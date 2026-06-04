<?php

namespace App\Services\Yandex\Getters;

use App\Services\Yandex\FinanceOperationManager;
use App\Services\Yandex\Request\YandexClientV4;
use App\Services\Yandex\YandexService;

class AgencyCreditLimitsService extends YandexService
{
    public function handle(): array
    {
        $endpoint = 'GetCreditLimits';
        $financeOperationManager = new FinanceOperationManager($this->yandexClient, $endpoint);

        $response = new YandexClientV4($this->token)
            ->finance($financeOperationManager)
            ->send($endpoint);

        return $response->json();
    }
}
