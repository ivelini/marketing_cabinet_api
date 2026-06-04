<?php

namespace App\Http\Controllers\Api\Yandex;

use App\Http\Controllers\Controller;
use App\Models\YandexClient;
use Illuminate\Http\Resources\Json\JsonResource;

class YandexAuthController extends Controller
{
    public function __invoke(): JsonResource
    {
        $yandexClient = YandexClient::query()->first();

        if ($yandexClient?->not_expire) {
            return $this->success();
        }

        return $this->notAuth();
    }

    private function success(): JsonResource
    {
        return JsonResource::make([
            'status' => [
                'label' => 'Авторизован',
                'value' => 'enabled',
                'color' => '#009c90'
            ],
            'message' => 'Агентство авторизованно в Яндекс Директ',
        ]);
    }

    private function notAuth(): JsonResource
    {
        return JsonResource::make([
            'status' => [
                'label' => 'Не авторизован',
                'value' => 'disabled',
                'color' => '#d9012a'
            ],
            'message' => 'Требуется авторизация в Яндекс Директ',
            'auth_link' => 'https://oauth.yandex.ru/authorize?response_type=code&client_id=' .config('yandex.client_id'),
        ]);
    }
}
