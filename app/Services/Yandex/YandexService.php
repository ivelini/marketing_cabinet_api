<?php

namespace App\Services\Yandex;

use App\Models\YandexClient;

abstract class YandexService
{
    protected string $token;

    public function __construct(protected YandexClient  $yandexClient)
    {
        $this->token = new YandexTokenManager($yandexClient)->getToken();
    }
}
