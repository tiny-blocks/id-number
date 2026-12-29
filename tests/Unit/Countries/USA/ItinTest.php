<?php

declare(strict_types=1);

namespace Test\TinyBlocks\IdNumber\Unit\Countries\USA;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Country\Alpha2Code;
use TinyBlocks\IdNumber\Countries\USA\Itin;
use TinyBlocks\IdNumber\Exceptions\InvalidIdNumber;
use TinyBlocks\IdNumber\IdNumberType;

final class ItinTest extends TestCase
{
    protected function tearDown(): void
    {
        ini_restore('zend.exception_ignore_args');
        ini_restore('zend.exception_string_param_max_len');
    }

    public function testTypeThenItin(): void
    {
        /** @Given an ITIN */
        $number = Itin::from(value: '912701234');

        /** @When reading its type */
        $type = $number->type();

        /** @Then the type is ITIN */
        self::assertSame(IdNumberType::USA_ITIN, $type);
    }

    public function testCountryThenUnitedStates(): void
    {
        /** @Given an ITIN */
        $number = Itin::from(value: '912701234');

        /** @When reading its country */
        $country = $number->country();

        /** @Then the country is the United States */
        self::assertSame(Alpha2Code::UNITED_STATES_OF_AMERICA, $country->alpha2());
    }

    public function testMaskedThenHidesTheValue(): void
    {
        /** @Given an ITIN */
        $number = Itin::from(value: '912701234');

        /** @When masking it */
        $masked = $number->masked();

        /** @Then it shows only the last four digits */
        self::assertSame('***-**-1234', $masked);
    }

    #[DataProvider('formattedValuesDataProvider')]
    public function testFormattedThenReturnsTheDisplayForm(string $value, string $expected): void
    {
        /** @Given an ITIN */
        $number = Itin::from(value: $value);

        /** @When formatting it */
        $formatted = $number->formatted();

        /** @Then it has the display form of an ITIN */
        self::assertSame($expected, $formatted);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid ITIN, with or without separators */

        /** @When creating an Itin from it */
        $number = Itin::from(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testTryFromWhenValueIsInvalidThenReturnsNull(string $value): void
    {
        /** @Given a value that is not an ITIN */

        /** @When trying to create an Itin from it */
        $number = Itin::tryFrom(value: $value);

        /** @Then nothing is created */
        self::assertNull($number);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testTryFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid ITIN, with or without separators */

        /** @When trying to create an Itin from it */
        $number = Itin::tryFrom(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number?->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testFromWhenValueIsInvalidThenInvalidIdNumber(string $value): void
    {
        /** @Given a value that is not an ITIN */

        /** @Then an exception indicating an invalid number should be thrown */
        $this->expectException(InvalidIdNumber::class);

        /** @And its message does not carry the rejected value */
        $this->expectExceptionMessageMatches('/^The value is not a valid USA_ITIN\.$/');

        /** @When creating an Itin from it */
        Itin::from(value: $value);
    }

    public function testEqualsWhenNumbersDifferThenTheyAreNotEqual(): void
    {
        /** @Given an ITIN */
        $number = Itin::from(value: '912701234');

        /** @And another ITIN */
        $other = Itin::from(value: '913701234');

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
            /** @When creating an Itin from an invalid value */
            Itin::from(value: '912931234');
        } catch (InvalidIdNumber $exception) {
            /** @Then neither the message nor the stack trace carries the value */
            self::assertStringNotContainsString('912931234', (string)$exception);
        }
    }

    public function testEqualsWhenOnlyTheSeparatorsDifferThenTheyAreEqual(): void
    {
        /** @Given an ITIN written with separators */
        $number = Itin::from(value: '912-70-1234');

        /** @And the same ITIN written without them */
        $other = Itin::from(value: '912701234');

        /** @When comparing them */
        $isEqual = $number->equals(other: $other);

        /** @Then they are equal */
        self::assertTrue($isEqual);
    }

    public static function validValuesDataProvider(): array
    {
        return [
            'With separators'          => ['value' => '912-70-1234', 'expected' => '912701234'],
            'Without separators'       => ['value' => '912701234', 'expected' => '912701234'],
            'Surrounded by whitespace' => ['value' => "\t912701234\n", 'expected' => '912701234'],
            'Middle digits 50'         => ['value' => '900-50-0000', 'expected' => '900500000'],
            'Middle digits 59'         => ['value' => '900-59-0000', 'expected' => '900590000'],
            'Middle digits 60'         => ['value' => '900-60-0000', 'expected' => '900600000'],
            'Middle digits 65'         => ['value' => '900-65-0000', 'expected' => '900650000'],
            'Middle digits 70'         => ['value' => '900-70-0000', 'expected' => '900700000'],
            'Middle digits 79'         => ['value' => '900-79-0000', 'expected' => '900790000'],
            'Middle digits 80'         => ['value' => '900-80-0000', 'expected' => '900800000'],
            'Middle digits 88'         => ['value' => '900-88-0000', 'expected' => '900880000'],
            'Middle digits 90'         => ['value' => '900-90-0000', 'expected' => '900900000'],
            'Middle digits 92'         => ['value' => '900-92-0000', 'expected' => '900920000'],
            'Middle digits 94'         => ['value' => '900-94-0000', 'expected' => '900940000'],
            'Middle digits 99'         => ['value' => '900-99-0000', 'expected' => '900990000']
        ];
    }

    public static function invalidValuesDataProvider(): array
    {
        return [
            'Empty'                                   => ['value' => ''],
            'Eight digits'                            => ['value' => '91270123'],
            'Ten digits'                              => ['value' => '9127012340'],
            'Letter inside'                           => ['value' => '9127A1234'],
            'Unknown separator'                       => ['value' => '912_701234'],
            'Line break at the end inside separators' => ['value' => "91270123\n4"],
            'First digit other than 9'                => ['value' => '812-70-1234'],
            'Middle digits 00'                        => ['value' => '912-00-1234'],
            'Middle digits 49'                        => ['value' => '912-49-1234'],
            'Middle digits 66'                        => ['value' => '912-66-1234'],
            'Middle digits 69'                        => ['value' => '912-69-1234'],
            'Middle digits 89'                        => ['value' => '912-89-1234'],
            'Middle digits 93'                        => ['value' => '912-93-1234']
        ];
    }

    public static function formattedValuesDataProvider(): array
    {
        return [
            'Regular' => ['value' => '912701234', 'expected' => '912-70-1234']
        ];
    }
}
