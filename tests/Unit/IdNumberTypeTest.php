<?php

declare(strict_types=1);

namespace Test\TinyBlocks\IdNumber\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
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

final class IdNumberTypeTest extends TestCase
{
    protected function tearDown(): void
    {
        ini_restore('zend.exception_ignore_args');
        ini_restore('zend.exception_string_param_max_len');
    }

    #[DataProvider('countriesDataProvider')]
    public function testCountryThenItIsTheOneThatIssuesTheType(IdNumberType $type, string $expected): void
    {
        /** @Given a type of number */

        /** @When reading its country */
        $country = $type->country();

        /** @Then it is the country that issues it */
        self::assertSame($expected, $country->alpha3()->value);
    }

    #[DataProvider('typesDataProvider')]
    public function testTryCreateWhenValueIsInvalidThenReturnsNull(IdNumberType $type): void
    {
        /** @Given a type of number */

        /** @When trying to create a number from a value that breaks its rule */
        $number = $type->tryCreate(value: '000000000');

        /** @Then nothing is created */
        self::assertNull($number);
    }

    #[DataProvider('typesDataProvider')]
    public function testCreateWhenValueIsInvalidThenInvalidIdNumber(IdNumberType $type): void
    {
        /** @Given a type of number */

        /** @Then an exception indicating an invalid number should be thrown */
        $this->expectException(InvalidIdNumber::class);

        /** @When creating a number from a value that breaks its rule */
        $type->create(value: '000000000');
    }

    #[DataProvider('personsDataProvider')]
    public function testIsLegalPersonThenOnlyTheTypesOfCompaniesAre(IdNumber $number, bool $isLegalPerson): void
    {
        /** @Given a number of each type */

        /** @When asking whether it belongs to a legal person */
        $actual = $number->isLegalPerson();

        /** @Then only the numbers of companies do */
        self::assertSame($isLegalPerson, $actual);

        /** @And the type gives the same answer */
        self::assertSame($isLegalPerson, $number->type()->isLegalPerson());
    }

    #[DataProvider('personsDataProvider')]
    public function testIsNaturalPersonThenItIsTheOppositeOfLegalPerson(IdNumber $number, bool $isLegalPerson): void
    {
        /** @Given a number of each type */

        /** @When asking whether it belongs to a natural person */
        $actual = $number->isNaturalPerson();

        /** @Then the numbers of companies do not */
        self::assertSame(!$isLegalPerson, $actual);

        /** @And the type gives the same answer */
        self::assertSame(!$isLegalPerson, $number->type()->isNaturalPerson());
    }

    #[DataProvider('numbersDataProvider')]
    public function testCreateWhenValueIsValidThenItIsTheNumberOfTheType(
        string $code,
        IdNumber $expected
    ): void {
        /** @Given a type only known at runtime */
        $type = IdNumberType::from($code);

        /** @When creating a number of that type */
        $number = $type->create(value: $expected->formatted());

        /** @Then it is equal to the one its own class creates */
        self::assertTrue($expected->equals(other: $number));

        /** @And it tells the same type */
        self::assertSame($type, $number->type());
    }

    public function testCreateWhenValueIsInvalidThenTheExceptionTellsOnlyTheType(): void
    {
        /** @Given stack traces that carry the arguments of every call */
        ini_set('zend.exception_ignore_args', '0');

        /** @And that show each argument in full */
        ini_set('zend.exception_string_param_max_len', '64');

        try {
            /** @When creating a CPF with a wrong check digit */
            IdNumberType::BRA_CPF->create(value: '28001238930');
        } catch (InvalidIdNumber $exception) {
            /** @Then the exception tells the type */
            self::assertSame(IdNumberType::BRA_CPF, $exception->type);

            /** @And neither the message nor the stack trace carries the value */
            self::assertStringNotContainsString('28001238930', (string)$exception);
        }
    }

    public static function typesDataProvider(): array
    {
        $types = IdNumberType::cases();

        return array_map(static fn(IdNumberType $type): array => ['type' => $type], $types);
    }

    public static function numbersDataProvider(): array
    {
        return [
            'BRA_RG'       => ['code' => 'BRA_RG', 'expected' => Rg::from(value: '12.345.678-X')],
            'BRA_CPF'      => ['code' => 'BRA_CPF', 'expected' => Cpf::from(value: '280.012.389-38')],
            'USA_EIN'      => ['code' => 'USA_EIN', 'expected' => Ein::from(value: '12-3456789')],
            'USA_SSN'      => ['code' => 'USA_SSN', 'expected' => Ssn::from(value: '123-45-6789')],
            'BRA_CNPJ'     => ['code' => 'BRA_CNPJ', 'expected' => Cnpj::from(value: '12.ABC.345/01DE-35')],
            'USA_ITIN'     => ['code' => 'USA_ITIN', 'expected' => Itin::from(value: '912-70-1234')],
            'BRA_PASSPORT' => ['code' => 'BRA_PASSPORT', 'expected' => BrazilianPassport::from(value: 'FA123456')],
            'USA_PASSPORT' => ['code' => 'USA_PASSPORT', 'expected' => AmericanPassport::from(value: 'A12345678')]
        ];
    }

    public static function personsDataProvider(): array
    {
        return [
            'BRA_RG'       => ['number' => Rg::from(value: '12.345.678-X'), 'isLegalPerson' => false],
            'BRA_CPF'      => ['number' => Cpf::from(value: '280.012.389-38'), 'isLegalPerson' => false],
            'USA_EIN'      => ['number' => Ein::from(value: '12-3456789'), 'isLegalPerson' => true],
            'USA_SSN'      => ['number' => Ssn::from(value: '123-45-6789'), 'isLegalPerson' => false],
            'BRA_CNPJ'     => ['number' => Cnpj::from(value: '12.ABC.345/01DE-35'), 'isLegalPerson' => true],
            'USA_ITIN'     => ['number' => Itin::from(value: '912-70-1234'), 'isLegalPerson' => false],
            'BRA_PASSPORT' => ['number' => BrazilianPassport::from(value: 'FA123456'), 'isLegalPerson' => false],
            'USA_PASSPORT' => ['number' => AmericanPassport::from(value: 'A12345678'), 'isLegalPerson' => false]
        ];
    }

    public static function countriesDataProvider(): array
    {
        return [
            'BRA_RG'       => ['type' => IdNumberType::BRA_RG, 'expected' => 'BRA'],
            'BRA_CPF'      => ['type' => IdNumberType::BRA_CPF, 'expected' => 'BRA'],
            'USA_EIN'      => ['type' => IdNumberType::USA_EIN, 'expected' => 'USA'],
            'USA_SSN'      => ['type' => IdNumberType::USA_SSN, 'expected' => 'USA'],
            'BRA_CNPJ'     => ['type' => IdNumberType::BRA_CNPJ, 'expected' => 'BRA'],
            'USA_ITIN'     => ['type' => IdNumberType::USA_ITIN, 'expected' => 'USA'],
            'BRA_PASSPORT' => ['type' => IdNumberType::BRA_PASSPORT, 'expected' => 'BRA'],
            'USA_PASSPORT' => ['type' => IdNumberType::USA_PASSPORT, 'expected' => 'USA']
        ];
    }
}
