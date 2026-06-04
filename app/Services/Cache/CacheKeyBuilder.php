<?php

namespace App\Services\Cache;

use App\Enums\CacheTypeEnum;

class CacheKeyBuilder
{
    public static function budget(CacheTypeEnum|string $key): string
    {
        return 'budget:' . self::toString($key);
    }

    public static function account(CacheTypeEnum|string $key): string
    {
        return 'account:' . self::toString($key);
    }

    private static function toString(CacheTypeEnum|string $key): string
    {
        if ($key instanceof CacheTypeEnum) {
            return $key->value;
        }

        return (string) $key;
    }
}
