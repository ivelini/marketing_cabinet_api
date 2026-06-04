<?php

namespace App\ValueObjects;

use App\Casts\MoneyCast;
use Illuminate\Contracts\Database\Eloquent\Castable;

readonly class Money implements Castable
{
    //Количество денег в копейках
    private int $amount;
    private const int PRECISION = 2;

    public function __construct(?int $amount)
    {
        $this->amount = $amount ?? 0;
    }

    public static function fromRubles(float $rubles): self
    {
        return new self($rubles * 100);
    }

    public static function fromKopeks(?int $kopeks): self
    {
        return new self($kopeks);
    }

    public function toRubles(): float
    {
        return round($this->amount / 100, self::PRECISION);
    }

    public function toKopeks(): int
    {
        return $this->amount;
    }

    public function isZero(): bool
    {
        return $this->amount === 0;
    }

    public function plus(self $money): self
    {
        return new self($this->amount + $money->amount);
    }

    public function minus(self $money): self
    {
        return new self($this->amount - $money->amount);
    }

    public function equals(self $money): bool
    {
        return $this->amount === $money->amount;
    }

    public function gt(self $money): bool
    {
        return $this->amount > $money->amount;
    }

    public function lt(self $money): bool
    {
        return $this->amount < $money->amount;
    }

    public static function castUsing(array $arguments): string
    {
        return MoneyCast::class;
    }
}
