<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Internal;

use SensitiveParameter;

trait ModuloElevenBehavior
{
    use IdNumberBehavior;

    public static function tryFrom(#[SensitiveParameter] string $value): ?static
    {
        $number = WrittenNumber::from(value: $value)->matching(pattern: self::PATTERN);

        return !is_null($number) && ModuloEleven::upToWeight(highest: self::HIGHEST_WEIGHT)->matches(number: $number)
            ? new static(value: $number)
            : null;
    }
}
