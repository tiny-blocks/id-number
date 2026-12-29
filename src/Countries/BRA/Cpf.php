<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber\Countries\BRA;

use TinyBlocks\IdNumber\IdNumber;
use TinyBlocks\IdNumber\IdNumberType;
use TinyBlocks\IdNumber\Internal\ModuloElevenBehavior;
use TinyBlocks\Mapper\ScalarCodec;

/**
 * CPF, the taxpayer number of a person in Brazil.
 *
 * <p>It has 11 digits, and the last two are check digits. A number made of one repeated digit is refused, although
 * its check digits match.</p>
 *
 * @see https://www.gov.br/sped/pt-br/assuntos/documentos-fiscais/dere/manuais-e-documentos-tecnicos/versao-atual-1/04-leiautes-da-dere-anexo-ii-regras-de-validacao-v-1-2-0-2.pdf/@@display-file/file
 */
#[ScalarCodec(decode: 'from', encode: 'toString')]
final readonly class Cpf implements IdNumber
{
    use ModuloElevenBehavior;

    private const string MASK = '***.***.***-##';
    private const IdNumberType TYPE = IdNumberType::BRA_CPF;
    private const string FORMAT = '###.###.###-##';
    private const string PATTERN = '/^(\d)(?!\1{10}\z)\d{10}\z/';
    private const int HIGHEST_WEIGHT = 11;
}
