<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Internal;

use SensitiveParameter;

final readonly class ModuloEleven
{
    private const int ASCII_ZERO = 48;
    private const int CHECK_DIGITS = 2;
    private const int LOWEST_WEIGHT = 2;

    private function __construct(private int $weights)
    {
    }

    public static function upToWeight(int $highest): ModuloEleven
    {
        return new ModuloEleven(weights: ($highest - self::LOWEST_WEIGHT + 1));
    }

    public function matches(#[SensitiveParameter] string $number): bool
    {
        $firstSum = 0;
        $secondSum = 0;
        $lastIndex = (strlen($number) - self::CHECK_DIGITS - 1);

        for ($distance = 0; $distance <= $lastIndex; $distance++) {
            $amount = (ord($number[($lastIndex - $distance)]) - self::ASCII_ZERO);
            $firstSum += ($amount * (self::LOWEST_WEIGHT + ($distance % $this->weights)));
            $secondSum += ($amount * (self::LOWEST_WEIGHT + (($distance + 1) % $this->weights)));
        }

        $template = '%d%d';
        $first = ((($firstSum * 10) % 11) % 10);
        $second = (((($secondSum + ($first * self::LOWEST_WEIGHT)) * 10) % 11) % 10);

        return str_ends_with($number, sprintf($template, $first, $second));
    }
}
