<?php

namespace App\Services\Yandex\Request;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class YandexClient
{
    use HasCheckResponse;

    private PendingRequest $http;

    public function __construct(string $token, ?string $clientLogin = null)
    {
        $http = Http::acceptJson()->withToken($token);

        if ($clientLogin) {
            $http->withHeader('Client-Login', $clientLogin);
        }

        $this->http = $http;
    }

    public function send(string $endpoint, array $queryParams): Response
    {
        $url = YandexApi::url() . $endpoint;

        $response = $this->http
            ->post($url, $queryParams);

        $this->checkResponse($response, $url);

        return $response;
    }
}
