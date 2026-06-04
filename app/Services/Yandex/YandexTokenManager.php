<?php

namespace App\Services\Yandex;

use App\Models\YandexClient;
use Carbon\Carbon;

class YandexTokenManager
{
    public function __construct(private YandexClient $yandexClient)
    {

    }

    public function getToken(): string
    {
        if ($this->yandexClient->token_not_expire) {
            return $this->yandexClient->access_token;
        }

        $this->refreshToken();
        return $this->yandexClient->access_token;
    }

    private function refreshToken(): void
    {
        $token = new YandexOAuthService()
            ->refreshAccessToken($this->yandexClient->refresh_token);

        $this->updateYandexToken($token);
    }

    private function updateYandexToken(array $token): void
    {
        $this->yandexClient
            ->update([
                'access_token' => $token['access_token'],
                'refresh_token' => $token['refresh_token'],
                'expires_in' => Carbon::now()->addSeconds($token['expires_in']),
            ]);

        $this->yandexClient = $this->yandexClient->refresh();
    }
}
