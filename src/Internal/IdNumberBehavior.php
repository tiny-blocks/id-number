<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Internal;

use SensitiveParameter;
use TinyBlocks\Country\Country;
use TinyBlocks\IdNumber\Exceptions\InvalidIdNumber;
use TinyBlocks\IdNumber\IdNumberType;
use TinyBlocks\Vo\ValueObjectBehavior;

trait IdNumberBehavior
{
    use ValueObjectBehavior;

    private function __construct(#[SensitiveParameter] private readonly string $value)
    {
    }

    public static function from(#[SensitiveParameter] string $value): static
    {
        return (static::tryFrom(value: $value) ?? throw new InvalidIdNumber(type: self::TYPE));
    }

    public static function tryFrom(#[SensitiveParameter] string $value): ?static
    {
        $number = WrittenNumber::from(value: $value)->matching(pattern: self::PATTERN);

        return is_null($number) ? null : new static(value: $number);
    }

    public function type(): IdNumberType
    {
        return self::TYPE;
    }

    public function masked(): string
    {
        return Layout::from(layout: self::MASK)->filledWith(value: $this->value);
    }

    public function toJson(): string
    {
        $template = '"%s"';

        return sprintf($template, $this->value);
    }

    public function country(): Country
    {
        return self::TYPE->country();
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function formatted(): string
    {
        return Layout::from(layout: self::FORMAT)->filledWith(value: $this->value);
    }

    public function isLegalPerson(): bool
    {
        return self::TYPE->isLegalPerson();
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }

    public function isNaturalPerson(): bool
    {
        return self::TYPE->isNaturalPerson();
    }
}
