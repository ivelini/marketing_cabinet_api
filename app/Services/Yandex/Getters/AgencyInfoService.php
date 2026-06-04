<?php

namespace App\Services\Yandex\Getters;

use App\Services\Yandex\Request\YandexClient;
use App\Services\Yandex\YandexService;

class AgencyInfoService extends YandexService
{
    public function handle(): array
    {
        $response = new YandexClient($this->token)
            ->send('clients', [
                'method' => 'get',
                'params' => [
                    'FieldNames' => [
                        'ClientInfo',
                        'Login'
                    ]
                ]
            ]);

        return $this->getClientInfo($response->json());
    }

    private function getClientInfo(array $response): array
    {
        $client =  $response['result']['Clients'][0];

        return [
            'name' => $client['ClientInfo'],
            'login' => $client['Login'],
        ];
    }
}
