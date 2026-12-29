<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Countries\USA;

use TinyBlocks\IdNumber\IdNumber;
use TinyBlocks\IdNumber\IdNumberType;
use TinyBlocks\IdNumber\Internal\IdNumberBehavior;
use TinyBlocks\Mapper\ScalarCodec;

/**
 * SSN, the social security number of a person in the United States.
 *
 * <p>It has 9 digits and no check digit. The numbers that are never assigned are refused: the ones that start with
 * <code>000</code>, <code>666</code>, or <code>9</code>, and the ones with <code>00</code> in the middle or
 * <code>0000</code> at the end. So are <code>078-05-1120</code> and <code>219-09-9999</code>, which were printed on
 * sample cards.</p>
 *
 * <p>Masked, it shows the last four digits, as the tax authority truncates it.</p>
 *
 * @see https://www.ssa.gov/history/ssn/misused.html
 * @see https://secure.ssa.gov/poms.nsf/lnx/0110201035
 * @see https://www.ecfr.gov/current/title-26/section-301.6109-4
 */
#[ScalarCodec(decode: 'from', encode: 'toString')]
final readonly class Ssn implements IdNumber
{
    use IdNumberBehavior;

    private const string MASK = '***-**-####';
    private const IdNumberType TYPE = IdNumberType::USA_SSN;
    private const string FORMAT = '###-##-####';
    private const string PATTERN = '/^(?!000|666|9|078051120|219099999)\d{3}(?!00)\d{2}(?!0000)\d{4}\z/';
}
