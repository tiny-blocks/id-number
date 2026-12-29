<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Countries\BRA;

use TinyBlocks\IdNumber\IdNumber;
use TinyBlocks\IdNumber\IdNumberType;
use TinyBlocks\IdNumber\Internal\IdNumberBehavior;
use TinyBlocks\Mapper\ScalarCodec;

/**
 * Number of a passport of Brazil.
 *
 * <p>It has 2 letters and 6 digits, and no check digit. The format fits the document number of ICAO Doc 9303, of up to
 * 9 letters and digits.</p>
 *
 * @see https://www.icao.int/publications/doc-series/doc-9303
 */
#[ScalarCodec(decode: 'from', encode: 'toString')]
final readonly class Passport implements IdNumber
{
    use IdNumberBehavior;

    private const string MASK = '******##';
    private const IdNumberType TYPE = IdNumberType::BRA_PASSPORT;
    private const string FORMAT = '########';
    private const string PATTERN = '/^[A-Z]{2}\d{6}\z/';
}
