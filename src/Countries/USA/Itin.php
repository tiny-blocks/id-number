<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Countries\USA;

use TinyBlocks\IdNumber\IdNumber;
use TinyBlocks\IdNumber\IdNumberType;
use TinyBlocks\IdNumber\Internal\IdNumberBehavior;
use TinyBlocks\Mapper\ScalarCodec;

/**
 * ITIN, the taxpayer number of a person who is not eligible for an SSN in the United States.
 *
 * <p>It has 9 digits and no check digit. The first digit is <code>9</code>, and the fourth and fifth go from 50 to
 * 65, 70 to 88, 90 to 92, or 94 to 99.</p>
 *
 * <p>Masked, it shows the last four digits, as the tax authority truncates it.</p>
 *
 * @see https://www.irs.gov/irm/part3/irm_03-021-263r
 * @see https://www.ecfr.gov/current/title-26/section-301.6109-4
 */
#[ScalarCodec(decode: 'from', encode: 'toString')]
final readonly class Itin implements IdNumber
{
    use IdNumberBehavior;

    private const string MASK = '***-**-####';
    private const IdNumberType TYPE = IdNumberType::USA_ITIN;
    private const string FORMAT = '###-##-####';
    private const string PATTERN = '/^9\d{2}(?:5\d|6[0-5]|7\d|8[0-8]|9[0-24-9])\d{4}\z/';
}
