<?php

declare(strict_types=1);

namespace Test\TinyBlocks\IdNumber\Unit\Countries\BRA;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Country\Alpha2Code;
use TinyBlocks\IdNumber\Countries\BRA\Passport;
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
        $number = Passport::from(value: 'FA123456');

        /** @When reading its type */
        $type = $number->type();

        /** @Then the type is the one of a passport */
        self::assertSame(IdNumberType::BRA_PASSPORT, $type);
    }

    public function testCountryThenBrazil(): void
    {
        /** @Given a passport */
        $number = Passport::from(value: 'FA123456');

        /** @When reading its country */
        $country = $number->country();

        /** @Then the country is Brazil */
        self::assertSame(Alpha2Code::BRAZIL, $country->alpha2());
    }

    public function testMaskedThenHidesTheValue(): void
    {
        /** @Given a passport */
        $number = Passport::from(value: 'FA123456');

        /** @When masking it */
        $masked = $number->masked();

        /** @Then it shows only the last two characters */
        self::assertSame('******56', $masked);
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
        $this->expectExceptionMessageMatches('/^The value is not a valid BRA_PASSPORT\.$/');

        /** @When creating a Passport from it */
        Passport::from(value: $value);
    }

    public function testEqualsWhenNumbersDifferThenTheyAreNotEqual(): void
    {
        /** @Given a passport */
        $number = Passport::from(value: 'FA123456');

        /** @And another passport */
        $other = Passport::from(value: 'FB123456');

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
            Passport::from(value: 'F1234567');
        } catch (InvalidIdNumber $exception) {
            /** @Then neither the message nor the stack trace carries the value */
            self::assertStringNotContainsString('F1234567', (string)$exception);
        }
    }

    public function testEqualsWhenOnlyTheSeparatorsDifferThenTheyAreEqual(): void
    {
        /** @Given a passport written with separators */
        $number = Passport::from(value: 'fa 123456');

        /** @And the same passport written without them */
        $other = Passport::from(value: 'FA123456');

        /** @When comparing them */
        $isEqual = $number->equals(other: $other);

        /** @Then they are equal */
        self::assertTrue($isEqual);
    }

    public static function validValuesDataProvider(): array
    {
        return [
            'Regular'                  => ['value' => 'FA123456', 'expected' => 'FA123456'],
            'Lower case and a space'   => ['value' => 'fa 123456', 'expected' => 'FA123456'],
            'Surrounded by whitespace' => ['value' => "\tFA123456\n", 'expected' => 'FA123456']
        ];
    }

    public static function invalidValuesDataProvider(): array
    {
        return [
            'Empty'             => ['value' => ''],
            'Five digits'       => ['value' => 'FA12345'],
            'Seven digits'      => ['value' => 'FA1234567'],
            'One letter'        => ['value' => 'F1234567'],
            'Three letters'     => ['value' => 'FAB12345'],
            'Only digits'       => ['value' => '12345678'],
            'Unknown separator' => ['value' => 'FA_123456'],
            'Line break inside' => ['value' => "FA12\n3456"]
        ];
    }

    public static function formattedValuesDataProvider(): array
    {
        return [
            'Regular' => ['value' => 'fa 123456', 'expected' => 'FA123456']
        ];
    }
}
