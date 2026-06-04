<?php

namespace App\Services\Yandex\Getters;

use App\Services\Yandex\Request\YandexClient;
use App\Services\Yandex\YandexService;

class AgencyClientsService extends YandexService
{
    public function handle(): array
    {
        $response = new YandexClient($this->token)
            ->send('agencyclients', [
                'method' => 'get',
                'params' => [
                    'SelectionCriteria' => [
                        'Archived' => 'NO',
                    ],
                    'FieldNames' => [
                        'ClientId',
                        'ClientInfo',
                        'Login',
                    ]
                ],
            ]);

        return $response->json();
    }
}
