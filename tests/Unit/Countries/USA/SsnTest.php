<?php

declare(strict_types=1);

namespace Test\TinyBlocks\IdNumber\Unit\Countries\USA;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Country\Alpha2Code;
use TinyBlocks\IdNumber\Countries\USA\Ssn;
use TinyBlocks\IdNumber\Exceptions\InvalidIdNumber;
use TinyBlocks\IdNumber\IdNumberType;

final class SsnTest extends TestCase
{
    protected function tearDown(): void
    {
        ini_restore('zend.exception_ignore_args');
        ini_restore('zend.exception_string_param_max_len');
    }

    public function testTypeThenSsn(): void
    {
        /** @Given an SSN */
        $number = Ssn::from(value: '123456789');

        /** @When reading its type */
        $type = $number->type();

        /** @Then the type is SSN */
        self::assertSame(IdNumberType::USA_SSN, $type);
    }

    public function testCountryThenUnitedStates(): void
    {
        /** @Given an SSN */
        $number = Ssn::from(value: '123456789');

        /** @When reading its country */
        $country = $number->country();

        /** @Then the country is the United States */
        self::assertSame(Alpha2Code::UNITED_STATES_OF_AMERICA, $country->alpha2());
    }

    public function testMaskedThenHidesTheValue(): void
    {
        /** @Given an SSN */
        $number = Ssn::from(value: '123456789');

        /** @When masking it */
        $masked = $number->masked();

        /** @Then it shows only the last four digits */
        self::assertSame('***-**-6789', $masked);
    }

    #[DataProvider('formattedValuesDataProvider')]
    public function testFormattedThenReturnsTheDisplayForm(string $value, string $expected): void
    {
        /** @Given an SSN */
        $number = Ssn::from(value: $value);

        /** @When formatting it */
        $formatted = $number->formatted();

        /** @Then it has the display form of an SSN */
        self::assertSame($expected, $formatted);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid SSN, with or without separators */

        /** @When creating a Ssn from it */
        $number = Ssn::from(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testTryFromWhenValueIsInvalidThenReturnsNull(string $value): void
    {
        /** @Given a value that is not an SSN */

        /** @When trying to create a Ssn from it */
        $number = Ssn::tryFrom(value: $value);

        /** @Then nothing is created */
        self::assertNull($number);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testTryFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid SSN, with or without separators */

        /** @When trying to create a Ssn from it */
        $number = Ssn::tryFrom(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number?->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testFromWhenValueIsInvalidThenInvalidIdNumber(string $value): void
    {
        /** @Given a value that is not an SSN */

        /** @Then an exception indicating an invalid number should be thrown */
        $this->expectException(InvalidIdNumber::class);

        /** @And its message does not carry the rejected value */
        $this->expectExceptionMessageMatches('/^The value is not a valid USA_SSN\.$/');

        /** @When creating a Ssn from it */
        Ssn::from(value: $value);
    }

    public function testEqualsWhenNumbersDifferThenTheyAreNotEqual(): void
    {
        /** @Given an SSN */
        $number = Ssn::from(value: '123456789');

        /** @And another SSN */
        $other = Ssn::from(value: '234567890');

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
            /** @When creating a Ssn from an invalid value */
            Ssn::from(value: '666123456');
        } catch (InvalidIdNumber $exception) {
            /** @Then neither the message nor the stack trace carries the value */
            self::assertStringNotContainsString('666123456', (string)$exception);
        }
    }

    public function testEqualsWhenOnlyTheSeparatorsDifferThenTheyAreEqual(): void
    {
        /** @Given an SSN written with separators */
        $number = Ssn::from(value: '123-45-6789');

        /** @And the same SSN written without them */
        $other = Ssn::from(value: '123456789');

        /** @When comparing them */
        $isEqual = $number->equals(other: $other);

        /** @Then they are equal */
        self::assertTrue($isEqual);
    }

    public static function validValuesDataProvider(): array
    {
        return [
            'With separators'             => ['value' => '123-45-6789', 'expected' => '123456789'],
            'Without separators'          => ['value' => '123456789', 'expected' => '123456789'],
            'Surrounded by whitespace'    => ['value' => "\t123456789\n", 'expected' => '123456789'],
            'Lowest number'               => ['value' => '001-01-0001', 'expected' => '001010001'],
            'Area before the refused one' => ['value' => '665-01-0001', 'expected' => '665010001'],
            'Area after the refused one'  => ['value' => '667-01-0001', 'expected' => '667010001'],
            'Highest number'              => ['value' => '899-99-9999', 'expected' => '899999999'],
            'Next to the wallet sample'   => ['value' => '078-05-1121', 'expected' => '078051121'],
            'Next to the pamphlet sample' => ['value' => '219-09-9998', 'expected' => '219099998']
        ];
    }

    public static function invalidValuesDataProvider(): array
    {
        return [
            'Empty'                                   => ['value' => ''],
            'Eight digits'                            => ['value' => '12345678'],
            'Ten digits'                              => ['value' => '1234567890'],
            'Letter inside'                           => ['value' => '1234A6789'],
            'Unknown separator'                       => ['value' => '123_456789'],
            'Line break at the end inside separators' => ['value' => "12345678\n9"],
            'Area of zeros'                           => ['value' => '000-12-3456'],
            'Area 666'                                => ['value' => '666-12-3456'],
            'Lowest area of the 900 series'           => ['value' => '900-12-3456'],
            'Highest area of the 900 series'          => ['value' => '999-12-3456'],
            'Group of zeros'                          => ['value' => '123-00-6789'],
            'Serial of zeros'                         => ['value' => '123-45-0000'],
            'Number of the wallet sample card'        => ['value' => '078-05-1120'],
            'Number of the pamphlet sample card'      => ['value' => '219-09-9999']
        ];
    }

    public static function formattedValuesDataProvider(): array
    {
        return [
            'Regular'       => ['value' => '123456789', 'expected' => '123-45-6789'],
            'Leading zeros' => ['value' => '001010001', 'expected' => '001-01-0001']
        ];
    }
}
