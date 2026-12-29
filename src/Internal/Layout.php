<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Internal;

use SensitiveParameter;

final readonly class Layout
{
    private const array CONVERSIONS = ['#' => '%s', '*' => '%.0s*'];

    private function __construct(private string $template)
    {
    }

    public static function from(string $layout): Layout
    {
        return new Layout(template: strtr($layout, self::CONVERSIONS));
    }

    public function filledWith(#[SensitiveParameter] string $value): string
    {
        return vsprintf($this->template, str_split($value));
    }
}
