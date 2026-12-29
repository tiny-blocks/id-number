<?php

declare(strict_types=1);

namespace Test\TinyBlocks\IdNumber\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Test\TinyBlocks\IdNumber\Models\Holder;
use TinyBlocks\IdNumber\Countries\BRA\Cnpj;
use TinyBlocks\IdNumber\Countries\BRA\Cpf;
use TinyBlocks\IdNumber\Countries\BRA\Passport as BrazilianPassport;
use TinyBlocks\IdNumber\Countries\BRA\Rg;
use TinyBlocks\IdNumber\Countries\USA\Ein;
use TinyBlocks\IdNumber\Countries\USA\Itin;
use TinyBlocks\IdNumber\Countries\USA\Passport as AmericanPassport;
use TinyBlocks\IdNumber\Countries\USA\Ssn;
use TinyBlocks\IdNumber\Exceptions\InvalidIdNumber;
use TinyBlocks\IdNumber\IdNumber;
use TinyBlocks\IdNumber\IdNumberType;
use TinyBlocks\Mapper\Mapper;

final class JsonTest extends TestCase
{
    private const string HOLDER = '{"rg":"12345678X","cpf":"28001238938","ein":"123456789","ssn":"123456789",'
        . '"cnpj":"12ABC34501DE35","itin":"912701234","preferred":"BRA_CPF",'
        . '"americanPassport":"A12345678","brazilianPassport":"FA123456"}';

    #[DataProvider('numbersDataProvider')]
    public function testToJsonThenGivesTheTextJsonEncodeWrites(IdNumber $number, string $expected): void
    {
        /** @Given a number */

        /** @When converting it to JSON */
        $json = $number->toJson();

        /** @Then it is the expected text */
        self::assertSame($expected, $json);

        /** @And json_encode writes the same */
        self::assertSame($expected, json_encode($number));
    }

    public function testToObjectWhenMapperReadsAHolderThenItWritesTheSameText(): void
    {
        /** @Given a mapper without any configuration */
        $mapper = Mapper::create();

        /** @When the mapper reads a holder */
        $holder = $mapper->toObject(type: Holder::class, source: self::HOLDER);

        /** @Then each number is the one that was written */
        self::assertSame(self::HOLDER, json_encode($holder));

        /** @And a number is equal to the one its class creates */
        self::assertTrue($holder->cpf->equals(other: Cpf::from(value: '28001238938')));
    }

    public function testJsonEncodeWhenHolderIsGivenThenItIsTheTextTheMapperWrites(): void
    {
        /** @Given a holder with a number of every class that has a rule */
        $holder = new Holder(
            rg: Rg::from(value: '12.345.678-X'),
            cpf: Cpf::from(value: '280.012.389-38'),
            ein: Ein::from(value: '12-3456789'),
            ssn: Ssn::from(value: '123-45-6789'),
            cnpj: Cnpj::from(value: '12.ABC.345/01DE-35'),
            itin: Itin::from(value: '912-70-1234'),
            preferred: IdNumberType::BRA_CPF,
            americanPassport: AmericanPassport::from(value: 'A12345678'),
            brazilianPassport: BrazilianPassport::from(value: 'FA123456')
        );

        /** @When encoding it as JSON */
        $json = json_encode($holder);

        /** @Then each number is its canonical value */
        self::assertSame(self::HOLDER, $json);

        /** @And the mapper writes the same */
        self::assertSame(self::HOLDER, Mapper::create()->toJson(source: $holder));
    }

    public function testToObjectWhenMapperReadsAWrongCheckDigitThenInvalidIdNumber(): void
    {
        /** @Given a holder whose CPF has a wrong check digit */
        $source = str_replace('28001238938', '28001238930', self::HOLDER);

        /** @Then an exception indicating an invalid number should be thrown */
        $this->expectException(InvalidIdNumber::class);

        /** @When the mapper reads the holder */
        Mapper::create()->toObject(type: Holder::class, source: $source);
    }

    public static function numbersDataProvider(): array
    {
        return [
            'CPF'  => ['number' => Cpf::from(value: '280.012.389-38'), 'expected' => '"28001238938"'],
            'EIN'  => ['number' => Ein::from(value: '12-3456789'), 'expected' => '"123456789"'],
            'CNPJ' => ['number' => Cnpj::from(value: '12.abc.345/01de-35'), 'expected' => '"12ABC34501DE35"']
        ];
    }
}
