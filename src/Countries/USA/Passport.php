<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Countries\USA;

use TinyBlocks\IdNumber\IdNumber;
use TinyBlocks\IdNumber\IdNumberType;
use TinyBlocks\IdNumber\Internal\IdNumberBehavior;
use TinyBlocks\Mapper\ScalarCodec;

/**
 * Number of a passport of the United States.
 *
 * <p>It has a letter and 8 digits, or 9 digits when it was issued in the earlier design. It has no check digit.
 * The format fits the document number of ICAO Doc 9303, of up to 9 letters and digits.</p>
 *
 * @see https://www.icao.int/publications/doc-series/doc-9303
 * @see https://travel.state.gov/content/travel/en/passports/passport-help/next-generation-passport.html
 */
#[ScalarCodec(decode: 'from', encode: 'toString')]
final readonly class Passport implements IdNumber
{
    use IdNumberBehavior;

    private const string MASK = '*******##';
    private const IdNumberType TYPE = IdNumberType::USA_PASSPORT;
    private const string FORMAT = '#########';
    private const string PATTERN = '/^(?!0{9}\z)[A-Z\d]\d{8}\z/';
}
