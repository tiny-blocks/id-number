<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Internal;

use SensitiveParameter;

final readonly class WrittenNumber
{
    private const array SEPARATORS = [' ', '-', '.', '/'];
    private const string WHITESPACE = " \t\n\r\v";

    private function __construct(#[SensitiveParameter] private string $characters)
    {
    }

    public static function from(#[SensitiveParameter] string $value): WrittenNumber
    {
        $characters = str_replace(self::SEPARATORS, '', trim($value, self::WHITESPACE));

        return new WrittenNumber(characters: strtoupper($characters));
    }

    public function matching(string $pattern): ?string
    {
        return preg_match($pattern, $this->characters) === 1 ? $this->characters : null;
    }
}
