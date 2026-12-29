<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Countries\BRA;

use TinyBlocks\IdNumber\IdNumber;
use TinyBlocks\IdNumber\IdNumberType;
use TinyBlocks\IdNumber\Internal\IdNumberBehavior;
use TinyBlocks\Mapper\ScalarCodec;

/**
 * RG, the number of the identity card that each state of Brazil issues.
 *
 * <p>Each state has its own length and its own check digit, and there is no national rule, so only the format is
 * checked: 5 to 14 characters, which are up to two letters, the digits, and an optional <code>X</code> at the end. The
 * value does not tell the state, and two states may issue the same number.</p>
 */
#[ScalarCodec(decode: 'from', encode: 'toString')]
final readonly class Rg implements IdNumber
{
    use IdNumberBehavior;

    private const IdNumberType TYPE = IdNumberType::BRA_RG;
    private const string PATTERN = '/^(?=.{5,14}\z)(?!0+\z)[A-Z]{0,2}\d+X?\z/';
    private const int VISIBLE_LENGTH = 2;

    public function masked(): string
    {
        $visible = substr($this->value, -self::VISIBLE_LENGTH);

        return str_pad($visible, strlen($this->value), '*', STR_PAD_LEFT);
    }

    public function formatted(): string
    {
        return $this->value;
    }
}
