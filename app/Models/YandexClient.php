<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $login
 * @property string $access_token
 * @property string $refresh_token
 * @property int $financial_operations_count
 * @property Carbon $expires_in
 *
 * @property bool $token_not_expire
 *
 */
class YandexClient extends Model
{
    protected $fillable = [
        'name',
        'login',
        'financial_operations_count',
        'access_token',
        'refresh_token',
        'expires_in',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'expires_in' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function tokenNotExpire(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => $this->expires_in->gt(now())
        );
    }
}
