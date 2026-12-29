<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Countries\USA;

use TinyBlocks\IdNumber\IdNumber;
use TinyBlocks\IdNumber\IdNumberType;
use TinyBlocks\IdNumber\Internal\IdNumberBehavior;
use TinyBlocks\Mapper\ScalarCodec;

/**
 * EIN, the taxpayer number of a company in the United States.
 *
 * <p>It has 9 digits and no check digit. The first two are a prefix, which must be one that the tax authority
 * uses.</p>
 *
 * <p>Masked, it shows the last four digits, as the tax authority truncates it.</p>
 *
 * @see https://www.irs.gov/businesses/small-businesses-self-employed/valid-eins
 * @see https://www.ecfr.gov/current/title-26/section-301.6109-4
 */
#[ScalarCodec(decode: 'from', encode: 'toString')]
final readonly class Ein implements IdNumber
{
    use IdNumberBehavior;

    private const string MASK = '**-***####';
    private const IdNumberType TYPE = IdNumberType::USA_EIN;
    private const string FORMAT = '##-#######';
    private const string PATTERN = '/^(?:0[1-6]|1[0-6]|2[0-7]|3\d|4[0-8]|5\d|6[0-8]|7[1-7]|8[0-8]|9[0-589])\d{7}\z/';
}
