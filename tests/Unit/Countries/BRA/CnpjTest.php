<?php

declare(strict_types=1);

namespace Test\TinyBlocks\IdNumber\Unit\Countries\BRA;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Country\Alpha2Code;
use TinyBlocks\IdNumber\Countries\BRA\Cnpj;
use TinyBlocks\IdNumber\Exceptions\InvalidIdNumber;
use TinyBlocks\IdNumber\IdNumberType;

final class CnpjTest extends TestCase
{
    protected function tearDown(): void
    {
        ini_restore('zend.exception_ignore_args');
        ini_restore('zend.exception_string_param_max_len');
    }

    public function testTypeThenCnpj(): void
    {
        /** @Given a CNPJ */
        $number = Cnpj::from(value: '12ABC34501DE35');

        /** @When reading its type */
        $type = $number->type();

        /** @Then the type is CNPJ */
        self::assertSame(IdNumberType::BRA_CNPJ, $type);
    }

    public function testCountryThenBrazil(): void
    {
        /** @Given a CNPJ */
        $number = Cnpj::from(value: '12ABC34501DE35');

        /** @When reading its country */
        $country = $number->country();

        /** @Then the country is Brazil */
        self::assertSame(Alpha2Code::BRAZIL, $country->alpha2());
    }

    public function testMaskedThenHidesTheValue(): void
    {
        /** @Given a CNPJ */
        $number = Cnpj::from(value: '12ABC34501DE35');

        /** @When masking it */
        $masked = $number->masked();

        /** @Then it shows only the last two characters */
        self::assertSame('**.***.***/****-35', $masked);
    }

    #[DataProvider('formattedValuesDataProvider')]
    public function testFormattedThenReturnsTheDisplayForm(string $value, string $expected): void
    {
        /** @Given a CNPJ */
        $number = Cnpj::from(value: $value);

        /** @When formatting it */
        $formatted = $number->formatted();

        /** @Then it has the display form of a CNPJ */
        self::assertSame($expected, $formatted);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid CNPJ, with or without separators */

        /** @When creating a Cnpj from it */
        $number = Cnpj::from(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testTryFromWhenValueIsInvalidThenReturnsNull(string $value): void
    {
        /** @Given a value that is not a CNPJ */

        /** @When trying to create a Cnpj from it */
        $number = Cnpj::tryFrom(value: $value);

        /** @Then nothing is created */
        self::assertNull($number);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testTryFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid CNPJ, with or without separators */

        /** @When trying to create a Cnpj from it */
        $number = Cnpj::tryFrom(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number?->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testFromWhenValueIsInvalidThenInvalidIdNumber(string $value): void
    {
        /** @Given a value that is not a CNPJ */

        /** @Then an exception indicating an invalid number should be thrown */
        $this->expectException(InvalidIdNumber::class);

        /** @And its message does not carry the rejected value */
        $this->expectExceptionMessageMatches('/^The value is not a valid BRA_CNPJ\.$/');

        /** @When creating a Cnpj from it */
        Cnpj::from(value: $value);
    }

    public function testEqualsWhenNumbersDifferThenTheyAreNotEqual(): void
    {
        /** @Given a CNPJ */
        $number = Cnpj::from(value: '12ABC34501DE35');

        /** @And another CNPJ */
        $other = Cnpj::from(value: '16727230000197');

        /** @When comparing them */
        $isEqual = $number->equals(other: $other);

        /** @Then they are not equal */
        self::assertFalse($isEqual);
    }

    public function testFromWhenValueIsInvalidThenTraceOmitsTheValue(): void
    {
        /** @Given stack traces that carry the arguments of every call */
        ini_set('zend.exception_ignore_args', '0');

        /** @And that show each argument in full */
        ini_set('zend.exception_string_param_max_len', '64');

        try {
            /** @When creating a Cnpj from an invalid value */
            Cnpj::from(value: '16727230000190');
        } catch (InvalidIdNumber $exception) {
            /** @Then neither the message nor the stack trace carries the value */
            self::assertStringNotContainsString('16727230000190', (string)$exception);
        }
    }

    public function testEqualsWhenOnlyTheSeparatorsDifferThenTheyAreEqual(): void
    {
        /** @Given a CNPJ written with separators */
        $number = Cnpj::from(value: '12.ABC.345/01DE-35');

        /** @And the same CNPJ written without them */
        $other = Cnpj::from(value: '12ABC34501DE35');

        /** @When comparing them */
        $isEqual = $number->equals(other: $other);

        /** @Then they are equal */
        self::assertTrue($isEqual);
    }

    public static function validValuesDataProvider(): array
    {
        return [
            'Alphanumeric, published'        => ['value' => '12.ABC.345/01DE-35', 'expected' => '12ABC34501DE35'],
            'Alphanumeric in lower case'     => ['value' => '12.abc.345/01de-35', 'expected' => '12ABC34501DE35'],
            'Numeric'                        => ['value' => '16.727.230/0001-97', 'expected' => '16727230000197'],
            'Surrounded by whitespace'       => ['value' => "\t16727230000197\n", 'expected' => '16727230000197'],
            'Leading zeros'                  => ['value' => '00000000000191', 'expected' => '00000000000191'],
            'As many digits as a CPF'        => ['value' => '000046ABC00100', 'expected' => '000046ABC00100'],
            'Both check digits wrap to zero' => ['value' => '00010000028000', 'expected' => '00010000028000']
        ];
    }

    public static function invalidValuesDataProvider(): array
    {
        return [
            'Empty'                                  => ['value' => ''],
            'Thirteen characters'                    => ['value' => '1672723000019'],
            'Fifteen characters'                     => ['value' => '167272300001970'],
            'Letter as a check digit'                => ['value' => '12ABC34501DEA5'],
            'Unknown separator'                      => ['value' => '16_727_230_0001_97'],
            'Letter that is not ASCII'               => ['value' => '12ÁBC34501DE35'],
            'Only zeros'                             => ['value' => '00000000000000'],
            'One repeated digit'                     => ['value' => '11111111111111'],
            'Wrong first check digit'                => ['value' => '16727230000103'],
            'Wrong second check digit'               => ['value' => '16727230000190'],
            'Alphanumeric, wrong first check digit'  => ['value' => '12ABC34501DE00'],
            'Alphanumeric, wrong second check digit' => ['value' => '12ABC34501DE30']
        ];
    }

    public static function formattedValuesDataProvider(): array
    {
        return [
            'Numeric'      => ['value' => '16727230000197', 'expected' => '16.727.230/0001-97'],
            'Alphanumeric' => ['value' => '12ABC34501DE35', 'expected' => '12.ABC.345/01DE-35']
        ];
    }
}
