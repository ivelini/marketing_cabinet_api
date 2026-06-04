<?php

namespace App\Services\Yandex\Request;

class YandexApi
{
    public static function url(): string
    {
        return config('yandex.sandbox')
            ? 'https://api-sandbox.direct.yandex.com/json/v5/'
            : 'https://api.direct.yandex.com/json/v5/';
    }

    public static function urlV4(): string
    {
        return config('yandex.sandbox')
            ? 'https://api-sandbox.direct.yandex.ru/live/v4/json'
            : 'https://api.direct.yandex.ru/live/v4/json/';
    }
}
