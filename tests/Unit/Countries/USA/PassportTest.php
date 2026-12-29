<?php

declare(strict_types=1);

namespace Test\TinyBlocks\IdNumber\Unit\Countries\USA;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Country\Alpha2Code;
use TinyBlocks\IdNumber\Countries\USA\Passport;
use TinyBlocks\IdNumber\Exceptions\InvalidIdNumber;
use TinyBlocks\IdNumber\IdNumberType;

final class PassportTest extends TestCase
{
    protected function tearDown(): void
    {
        ini_restore('zend.exception_ignore_args');
        ini_restore('zend.exception_string_param_max_len');
    }

    public function testTypeThenPassport(): void
    {
        /** @Given a passport */
        $number = Passport::from(value: 'A12345678');

        /** @When reading its type */
        $type = $number->type();

        /** @Then the type is the one of a passport */
        self::assertSame(IdNumberType::USA_PASSPORT, $type);
    }

    public function testCountryThenUnitedStates(): void
    {
        /** @Given a passport */
        $number = Passport::from(value: 'A12345678');

        /** @When reading its country */
        $country = $number->country();

        /** @Then the country is the United States */
        self::assertSame(Alpha2Code::UNITED_STATES_OF_AMERICA, $country->alpha2());
    }

    public function testMaskedThenHidesTheValue(): void
    {
        /** @Given a passport */
        $number = Passport::from(value: 'A12345678');

        /** @When masking it */
        $masked = $number->masked();

        /** @Then it shows only the last two characters */
        self::assertSame('*******78', $masked);
    }

    #[DataProvider('formattedValuesDataProvider')]
    public function testFormattedThenReturnsTheDisplayForm(string $value, string $expected): void
    {
        /** @Given a passport */
        $number = Passport::from(value: $value);

        /** @When formatting it */
        $formatted = $number->formatted();

        /** @Then it has the display form of a passport */
        self::assertSame($expected, $formatted);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid passport, with or without separators */

        /** @When creating a Passport from it */
        $number = Passport::from(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testTryFromWhenValueIsInvalidThenReturnsNull(string $value): void
    {
        /** @Given a value that is not a passport */

        /** @When trying to create a Passport from it */
        $number = Passport::tryFrom(value: $value);

        /** @Then nothing is created */
        self::assertNull($number);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testTryFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid passport, with or without separators */

        /** @When trying to create a Passport from it */
        $number = Passport::tryFrom(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number?->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testFromWhenValueIsInvalidThenInvalidIdNumber(string $value): void
    {
        /** @Given a value that is not a passport */

        /** @Then an exception indicating an invalid number should be thrown */
        $this->expectException(InvalidIdNumber::class);

        /** @And its message does not carry the rejected value */
        $this->expectExceptionMessageMatches('/^The value is not a valid USA_PASSPORT\.$/');

        /** @When creating a Passport from it */
        Passport::from(value: $value);
    }

    public function testEqualsWhenNumbersDifferThenTheyAreNotEqual(): void
    {
        /** @Given a passport */
        $number = Passport::from(value: 'A12345678');

        /** @And another passport */
        $other = Passport::from(value: 'B12345678');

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
            /** @When creating a Passport from an invalid value */
            Passport::from(value: 'AB1234567');
        } catch (InvalidIdNumber $exception) {
            /** @Then neither the message nor the stack trace carries the value */
            self::assertStringNotContainsString('AB1234567', (string)$exception);
        }
    }

    public function testEqualsWhenOnlyTheSeparatorsDifferThenTheyAreEqual(): void
    {
        /** @Given a passport written with separators */
        $number = Passport::from(value: 'a 12345678');

        /** @And the same passport written without them */
        $other = Passport::from(value: 'A12345678');

        /** @When comparing them */
        $isEqual = $number->equals(other: $other);

        /** @Then they are equal */
        self::assertTrue($isEqual);
    }

    public static function validValuesDataProvider(): array
    {
        return [
            'Letter and digits'        => ['value' => 'A12345678', 'expected' => 'A12345678'],
            'Only digits'              => ['value' => '512345678', 'expected' => '512345678'],
            'Leading zeros'            => ['value' => '000000001', 'expected' => '000000001'],
            'Lower case and a space'   => ['value' => 'a 12345678', 'expected' => 'A12345678'],
            'Surrounded by whitespace' => ['value' => "\tA12345678\n", 'expected' => 'A12345678']
        ];
    }

    public static function invalidValuesDataProvider(): array
    {
        return [
            'Empty'             => ['value' => ''],
            'Eight characters'  => ['value' => 'A1234567'],
            'Ten characters'    => ['value' => 'A123456789'],
            'Two letters'       => ['value' => 'AB1234567'],
            'Letter at the end' => ['value' => '12345678A'],
            'Only zeros'        => ['value' => '000000000'],
            'Unknown separator' => ['value' => 'A_12345678'],
            'Line break inside' => ['value' => "A1234\n5678"]
        ];
    }

    public static function formattedValuesDataProvider(): array
    {
        return [
            'Regular' => ['value' => 'a 12345678', 'expected' => 'A12345678']
        ];
    }
}
