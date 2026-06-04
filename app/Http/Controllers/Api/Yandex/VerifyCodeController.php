<?php

namespace App\Http\Controllers\Api\Yandex;

use App\Http\Controllers\Controller;
use App\Models\YandexClient;
use App\Services\Yandex\Getters\AgencyInfoService;
use App\Services\Yandex\YandexOAuthService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VerifyCodeController extends Controller
{
    public function __invoke(Request $request): JsonResource
    {
        $data = [
            'status' => 'Success',
        ];

        try {
            $this->getYandexClient($request->input('code'));
        } catch (\Throwable $exception) {
            $data = [
                'status' => 'Error',
                'message' => $exception->getMessage(),
            ];
        }

        return JsonResource::make($data);
    }

    private function getYandexClient(string $code): void
    {
        $token = new YandexOAuthService()->getTokenByCode($code);
        $yandexClient = $this->makeYandexToken($token);
        $agencyInfo = new AgencyInfoService($yandexClient)->handle();

        YandexClient::updateOrCreate(
            [
                'login' => $agencyInfo['login'],
            ],
            [
                'name' => $agencyInfo['name'],
                'access_token' => $yandexClient->access_token,
                'refresh_token' => $yandexClient->refresh_token,
                'expires_in' => $yandexClient->expires_in,
            ]
        );
    }


    private function makeYandexToken(array $token): YandexClient
    {
        return new YandexClient([
            'access_token' => $token['access_token'],
            'refresh_token' => $token['refresh_token'],
            'expires_in' => Carbon::now()->addSeconds($token['expires_in']),
        ]);
    }
}
