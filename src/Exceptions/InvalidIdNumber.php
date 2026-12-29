<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Exceptions;

use InvalidArgumentException;
use TinyBlocks\IdNumber\IdNumberType;

/**
 * Raised when a value breaks the rule of its type.
 *
 * <p>Neither the message nor the frames of this library in the stack trace carry the rejected value, because a
 * number identifies a person and an exception usually ends up in a log.</p>
 */
final class InvalidIdNumber extends InvalidArgumentException
{
    public function __construct(public readonly IdNumberType $type)
    {
        $template = 'The value is not a valid %s.';

        parent::__construct(message: sprintf($template, $type->value));
    }
}
