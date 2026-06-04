<?php

namespace App\Services\Yandex;

use App\Services\Yandex\Request\HasCheckResponse;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class YandexOAuthService
{
    use HasCheckResponse;

    public function getTokenByCode(string $code): array
    {
        $response = $this->request([
            'grant_type' => 'authorization_code',
            'code' => $code,
        ]);

        return $response->json();
    }

    public function refreshAccessToken(string $refreshToken): array
    {
        $response = $this->request([
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
        ]);

        return $response->json();
    }

    private function request(array $params): Response
    {
        $url = 'https://oauth.yandex.ru/token';
        $token = base64_encode(config('yandex.client_id') . ':' . config('yandex.client_secret'));

        $response = Http::asForm()
            ->withToken($token, 'Basic')
            ->post($url, $params);

        $this->checkResponse($response, $url);

        return $response;
    }
}
