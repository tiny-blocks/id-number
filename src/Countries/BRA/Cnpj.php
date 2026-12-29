<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Countries\BRA;

use TinyBlocks\IdNumber\IdNumber;
use TinyBlocks\IdNumber\IdNumberType;
use TinyBlocks\IdNumber\Internal\ModuloElevenBehavior;
use TinyBlocks\Mapper\ScalarCodec;

/**
 * CNPJ, the taxpayer number of a company in Brazil, in the numeric and in the alphanumeric format.
 *
 * <p>It has 12 digits or letters and 2 check digits. Lower case letters become upper case. A number made only of
 * zeros is refused, although its check digits match.</p>
 *
 * @see https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/documentos-tecnicos/cnpj/manual-dv-cnpj.pdf
 */
#[ScalarCodec(decode: 'from', encode: 'toString')]
final readonly class Cnpj implements IdNumber
{
    use ModuloElevenBehavior;

    private const string MASK = '**.***.***/****-##';
    private const IdNumberType TYPE = IdNumberType::BRA_CNPJ;
    private const string FORMAT = '##.###.###/####-##';
    private const string PATTERN = '/^(?!0{14}\z)[\dA-Z]{12}\d{2}\z/';
    private const int HIGHEST_WEIGHT = 9;
}
