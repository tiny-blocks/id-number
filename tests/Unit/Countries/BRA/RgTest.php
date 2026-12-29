<?php

declare(strict_types=1);

namespace Test\TinyBlocks\IdNumber\Unit\Countries\BRA;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Country\Alpha2Code;
use TinyBlocks\IdNumber\Countries\BRA\Rg;
use TinyBlocks\IdNumber\Exceptions\InvalidIdNumber;
use TinyBlocks\IdNumber\IdNumberType;

final class RgTest extends TestCase
{
    protected function tearDown(): void
    {
        ini_restore('zend.exception_ignore_args');
        ini_restore('zend.exception_string_param_max_len');
    }

    public function testTypeThenRg(): void
    {
        /** @Given an RG */
        $number = Rg::from(value: '12345678X');

        /** @When reading its type */
        $type = $number->type();

        /** @Then the type is the one of an RG */
        self::assertSame(IdNumberType::BRA_RG, $type);
    }

    public function testCountryThenBrazil(): void
    {
        /** @Given an RG */
        $number = Rg::from(value: '12345678X');

        /** @When reading its country */
        $country = $number->country();

        /** @Then the country is Brazil */
        self::assertSame(Alpha2Code::BRAZIL, $country->alpha2());
    }

    public function testMaskedThenHidesTheValue(): void
    {
        /** @Given an RG */
        $number = Rg::from(value: '12345678X');

        /** @When masking it */
        $masked = $number->masked();

        /** @Then it shows only the last two characters */
        self::assertSame('*******8X', $masked);
    }

    #[DataProvider('formattedValuesDataProvider')]
    public function testFormattedThenReturnsTheDisplayForm(string $value, string $expected): void
    {
        /** @Given an RG */
        $number = Rg::from(value: $value);

        /** @When formatting it */
        $formatted = $number->formatted();

        /** @Then it has the display form of an RG */
        self::assertSame($expected, $formatted);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid RG, with or without separators */

        /** @When creating an RG from it */
        $number = Rg::from(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testTryFromWhenValueIsInvalidThenReturnsNull(string $value): void
    {
        /** @Given a value that is not an RG */

        /** @When trying to create an RG from it */
        $number = Rg::tryFrom(value: $value);

        /** @Then nothing is created */
        self::assertNull($number);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testTryFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid RG, with or without separators */

        /** @When trying to create an RG from it */
        $number = Rg::tryFrom(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number?->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testFromWhenValueIsInvalidThenInvalidIdNumber(string $value): void
    {
        /** @Given a value that is not an RG */

        /** @Then an exception indicating an invalid number should be thrown */
        $this->expectException(InvalidIdNumber::class);

        /** @And its message does not carry the rejected value */
        $this->expectExceptionMessageMatches('/^The value is not a valid BRA_RG\.$/');

        /** @When creating an RG from it */
        Rg::from(value: $value);
    }

    public function testEqualsWhenNumbersDifferThenTheyAreNotEqual(): void
    {
        /** @Given an RG */
        $number = Rg::from(value: '12345678X');

        /** @And another RG */
        $other = Rg::from(value: '123456789');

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
            /** @When creating an RG from an invalid value */
            Rg::from(value: '12345678Y');
        } catch (InvalidIdNumber $exception) {
            /** @Then neither the message nor the stack trace carries the value */
            self::assertStringNotContainsString('12345678Y', (string)$exception);
        }
    }

    public function testEqualsWhenOnlyTheSeparatorsDifferThenTheyAreEqual(): void
    {
        /** @Given an RG written with separators */
        $number = Rg::from(value: '12.345.678-X');

        /** @And the same RG written without them */
        $other = Rg::from(value: '12345678X');

        /** @When comparing them */
        $isEqual = $number->equals(other: $other);

        /** @Then they are equal */
        self::assertTrue($isEqual);
    }

    public static function validValuesDataProvider(): array
    {
        return [
            'Separators and X'         => ['value' => '12.345.678-X', 'expected' => '12345678X'],
            'Lower case X'             => ['value' => '12.345.678-x', 'expected' => '12345678X'],
            'Letters of the state'     => ['value' => 'mg-12.345.678', 'expected' => 'MG12345678'],
            'One letter'               => ['value' => 'M1234567', 'expected' => 'M1234567'],
            'Leading zeros'            => ['value' => '00.123.456-7', 'expected' => '001234567'],
            'Minimum length'           => ['value' => '12345', 'expected' => '12345'],
            'Maximum length'           => ['value' => '12345678901234', 'expected' => '12345678901234'],
            'Number of the CPF'        => ['value' => '280.012.389-38', 'expected' => '28001238938'],
            'Surrounded by whitespace' => ['value' => "\t12345678X\n", 'expected' => '12345678X']
        ];
    }

    public static function invalidValuesDataProvider(): array
    {
        return [
            'Empty'                            => ['value' => ''],
            'Four characters'                  => ['value' => '1234'],
            'Fifteen characters'               => ['value' => '123456789012345'],
            'Only zeros'                       => ['value' => '00.000.000-0'],
            'Three letters'                    => ['value' => 'ABC12345'],
            'X in the middle'                  => ['value' => '1234X678'],
            'Letter other than X at the end'   => ['value' => '12345678Y'],
            'Only letters'                     => ['value' => 'ABX'],
            'Two letters and X without digits' => ['value' => 'AAAAX'],
            'Unknown separator'                => ['value' => '12_345_678'],
            'Line break inside'                => ['value' => "1234\n5678"]
        ];
    }

    public static function formattedValuesDataProvider(): array
    {
        return [
            'With a check character' => ['value' => '12.345.678-X', 'expected' => '12345678X'],
            'With letters'           => ['value' => 'MG-12.345.678', 'expected' => 'MG12345678']
        ];
    }
}
