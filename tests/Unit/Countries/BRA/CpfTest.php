<?php

declare(strict_types=1);

namespace Test\TinyBlocks\IdNumber\Unit\Countries\BRA;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Country\Alpha2Code;
use TinyBlocks\IdNumber\Countries\BRA\Cpf;
use TinyBlocks\IdNumber\Exceptions\InvalidIdNumber;
use TinyBlocks\IdNumber\IdNumberType;

final class CpfTest extends TestCase
{
    protected function tearDown(): void
    {
        ini_restore('zend.exception_ignore_args');
        ini_restore('zend.exception_string_param_max_len');
    }

    public function testTypeThenCpf(): void
    {
        /** @Given a CPF */
        $number = Cpf::from(value: '28001238938');

        /** @When reading its type */
        $type = $number->type();

        /** @Then the type is CPF */
        self::assertSame(IdNumberType::BRA_CPF, $type);
    }

    public function testCountryThenBrazil(): void
    {
        /** @Given a CPF */
        $number = Cpf::from(value: '28001238938');

        /** @When reading its country */
        $country = $number->country();

        /** @Then the country is Brazil */
        self::assertSame(Alpha2Code::BRAZIL, $country->alpha2());
    }

    public function testMaskedThenHidesTheValue(): void
    {
        /** @Given a CPF */
        $number = Cpf::from(value: '28001238938');

        /** @When masking it */
        $masked = $number->masked();

        /** @Then it shows only the last two characters */
        self::assertSame('***.***.***-38', $masked);
    }

    #[DataProvider('formattedValuesDataProvider')]
    public function testFormattedThenReturnsTheDisplayForm(string $value, string $expected): void
    {
        /** @Given a CPF */
        $number = Cpf::from(value: $value);

        /** @When formatting it */
        $formatted = $number->formatted();

        /** @Then it has the display form of a CPF */
        self::assertSame($expected, $formatted);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid CPF, with or without separators */

        /** @When creating a Cpf from it */
        $number = Cpf::from(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testTryFromWhenValueIsInvalidThenReturnsNull(string $value): void
    {
        /** @Given a value that is not a CPF */

        /** @When trying to create a Cpf from it */
        $number = Cpf::tryFrom(value: $value);

        /** @Then nothing is created */
        self::assertNull($number);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testTryFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid CPF, with or without separators */

        /** @When trying to create a Cpf from it */
        $number = Cpf::tryFrom(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number?->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testFromWhenValueIsInvalidThenInvalidIdNumber(string $value): void
    {
        /** @Given a value that is not a CPF */

        /** @Then an exception indicating an invalid number should be thrown */
        $this->expectException(InvalidIdNumber::class);

        /** @And its message does not carry the rejected value */
        $this->expectExceptionMessageMatches('/^The value is not a valid BRA_CPF\.$/');

        /** @When creating a Cpf from it */
        Cpf::from(value: $value);
    }

    public function testEqualsWhenNumbersDifferThenTheyAreNotEqual(): void
    {
        /** @Given a CPF */
        $number = Cpf::from(value: '28001238938');

        /** @And another CPF */
        $other = Cpf::from(value: '39053344705');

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
            /** @When creating a Cpf from an invalid value */
            Cpf::from(value: '28001238903');
        } catch (InvalidIdNumber $exception) {
            /** @Then neither the message nor the stack trace carries the value */
            self::assertStringNotContainsString('28001238903', (string)$exception);
        }
    }

    public function testEqualsWhenOnlyTheSeparatorsDifferThenTheyAreEqual(): void
    {
        /** @Given a CPF written with separators */
        $number = Cpf::from(value: '280.012.389-38');

        /** @And the same CPF written without them */
        $other = Cpf::from(value: '28001238938');

        /** @When comparing them */
        $isEqual = $number->equals(other: $other);

        /** @Then they are equal */
        self::assertTrue($isEqual);
    }

    public static function validValuesDataProvider(): array
    {
        return [
            'Published by the tax authority' => ['value' => '280.012.389-38', 'expected' => '28001238938'],
            'Without separators'             => ['value' => '39053344705', 'expected' => '39053344705'],
            'Surrounded by whitespace'       => ['value' => "\t28001238938\n", 'expected' => '28001238938'],
            'Surrounded by rare whitespace'  => ['value' => "\r\v 28001238938", 'expected' => '28001238938'],
            'Separators in other positions'  => ['value' => '28 0012389/38', 'expected' => '28001238938'],
            'Sequential digits'              => ['value' => '01234567890', 'expected' => '01234567890'],
            'Both check digits wrap to zero' => ['value' => '10000020800', 'expected' => '10000020800']
        ];
    }

    public static function invalidValuesDataProvider(): array
    {
        return [
            'Empty'                          => ['value' => ''],
            'Only separators'                => ['value' => '.-/ '],
            'Ten digits'                     => ['value' => '2800123893'],
            'Twelve digits'                  => ['value' => '280012389380'],
            'Letter inside'                  => ['value' => '28a001238938'],
            'Letter in the place of a digit' => ['value' => '2800123893A'],
            'Unknown separator'              => ['value' => '280_012_389_38'],
            'Line break inside'              => ['value' => "280012\n38938"],
            'Null byte at the end'           => ['value' => "28001238938\0"],
            'Null byte at the start'         => ['value' => "\x0028001238938"],
            'Digit that is not ASCII'        => ['value' => '2800123893²'],
            'Only zeros'                     => ['value' => '00000000000'],
            'One repeated digit'             => ['value' => '11111111111'],
            'Wrong first check digit'        => ['value' => '28001238903'],
            'Wrong second check digit'       => ['value' => '28001238930']
        ];
    }

    public static function formattedValuesDataProvider(): array
    {
        return [
            'Regular'              => ['value' => '28001238938', 'expected' => '280.012.389-38'],
            'Leading zero'         => ['value' => '01234567890', 'expected' => '012.345.678-90'],
            'Check digits of zero' => ['value' => '10000020800', 'expected' => '100.000.208-00']
        ];
    }
}
