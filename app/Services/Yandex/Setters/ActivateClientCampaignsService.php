<?php

namespace App\Services\Yandex\Setters;

use App\Models\Account;
use App\Services\Yandex\Request\YandexClient;
use App\Services\Yandex\YandexService;

class ActivateClientCampaignsService extends YandexService
{
    public function handle(Account $account, int|array $campaignIds): array
    {
        $response = new YandexClient($this->token, $account->login)
            ->send('campaigns', [
                'method' => 'resume',
                'params' => [
                    'SelectionCriteria' => [
                        'Ids' => $campaignIds
                    ]
                ]
            ]);

        return $response->json();
    }
}
