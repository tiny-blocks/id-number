<?php

declare(strict_types=1);

namespace Test\TinyBlocks\IdNumber\Models;

use TinyBlocks\IdNumber\Countries\BRA\Cnpj;
use TinyBlocks\IdNumber\Countries\BRA\Cpf;
use TinyBlocks\IdNumber\Countries\BRA\Passport as BrazilianPassport;
use TinyBlocks\IdNumber\Countries\BRA\Rg;
use TinyBlocks\IdNumber\Countries\USA\Ein;
use TinyBlocks\IdNumber\Countries\USA\Itin;
use TinyBlocks\IdNumber\Countries\USA\Passport as AmericanPassport;
use TinyBlocks\IdNumber\Countries\USA\Ssn;
use TinyBlocks\IdNumber\IdNumberType;

final readonly class Holder
{
    public function __construct(
        public Rg $rg,
        public Cpf $cpf,
        public Ein $ein,
        public Ssn $ssn,
        public Cnpj $cnpj,
        public Itin $itin,
        public IdNumberType $preferred,
        public AmericanPassport $americanPassport,
        public BrazilianPassport $brazilianPassport
    ) {
    }
}
