<?php

declare(strict_types=1);

namespace Test\TinyBlocks\IdNumber\Unit\Countries\USA;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Country\Alpha2Code;
use TinyBlocks\IdNumber\Countries\USA\Ein;
use TinyBlocks\IdNumber\Exceptions\InvalidIdNumber;
use TinyBlocks\IdNumber\IdNumberType;

final class EinTest extends TestCase
{
    protected function tearDown(): void
    {
        ini_restore('zend.exception_ignore_args');
        ini_restore('zend.exception_string_param_max_len');
    }

    public function testTypeThenEin(): void
    {
        /** @Given an EIN */
        $number = Ein::from(value: '123456789');

        /** @When reading its type */
        $type = $number->type();

        /** @Then the type is EIN */
        self::assertSame(IdNumberType::USA_EIN, $type);
    }

    public function testCountryThenUnitedStates(): void
    {
        /** @Given an EIN */
        $number = Ein::from(value: '123456789');

        /** @When reading its country */
        $country = $number->country();

        /** @Then the country is the United States */
        self::assertSame(Alpha2Code::UNITED_STATES_OF_AMERICA, $country->alpha2());
    }

    public function testMaskedThenHidesTheValue(): void
    {
        /** @Given an EIN */
        $number = Ein::from(value: '123456789');

        /** @When masking it */
        $masked = $number->masked();

        /** @Then it shows only the last four digits */
        self::assertSame('**-***6789', $masked);
    }

    #[DataProvider('formattedValuesDataProvider')]
    public function testFormattedThenReturnsTheDisplayForm(string $value, string $expected): void
    {
        /** @Given an EIN */
        $number = Ein::from(value: $value);

        /** @When formatting it */
        $formatted = $number->formatted();

        /** @Then it has the display form of an EIN */
        self::assertSame($expected, $formatted);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid EIN, with or without separators */

        /** @When creating an Ein from it */
        $number = Ein::from(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testTryFromWhenValueIsInvalidThenReturnsNull(string $value): void
    {
        /** @Given a value that is not an EIN */

        /** @When trying to create an Ein from it */
        $number = Ein::tryFrom(value: $value);

        /** @Then nothing is created */
        self::assertNull($number);
    }

    #[DataProvider('validValuesDataProvider')]
    public function testTryFromWhenValueIsValidThenItIsCanonical(string $value, string $expected): void
    {
        /** @Given a valid EIN, with or without separators */

        /** @When trying to create an Ein from it */
        $number = Ein::tryFrom(value: $value);

        /** @Then its value is the canonical one */
        self::assertSame($expected, $number?->toString());
    }

    #[DataProvider('invalidValuesDataProvider')]
    public function testFromWhenValueIsInvalidThenInvalidIdNumber(string $value): void
    {
        /** @Given a value that is not an EIN */

        /** @Then an exception indicating an invalid number should be thrown */
        $this->expectException(InvalidIdNumber::class);

        /** @And its message does not carry the rejected value */
        $this->expectExceptionMessageMatches('/^The value is not a valid USA_EIN\.$/');

        /** @When creating an Ein from it */
        Ein::from(value: $value);
    }

    public function testEqualsWhenNumbersDifferThenTheyAreNotEqual(): void
    {
        /** @Given an EIN */
        $number = Ein::from(value: '123456789');

        /** @And another EIN */
        $other = Ein::from(value: '133456789');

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
            /** @When creating an Ein from an invalid value */
            Ein::from(value: '893456789');
        } catch (InvalidIdNumber $exception) {
            /** @Then neither the message nor the stack trace carries the value */
            self::assertStringNotContainsString('893456789', (string)$exception);
        }
    }

    public function testEqualsWhenOnlyTheSeparatorsDifferThenTheyAreEqual(): void
    {
        /** @Given an EIN written with separators */
        $number = Ein::from(value: '12-3456789');

        /** @And the same EIN written without them */
        $other = Ein::from(value: '123456789');

        /** @When comparing them */
        $isEqual = $number->equals(other: $other);

        /** @Then they are equal */
        self::assertTrue($isEqual);
    }

    public static function validValuesDataProvider(): array
    {
        return [
            'With separators'          => ['value' => '12-3456789', 'expected' => '123456789'],
            'Without separators'       => ['value' => '123456789', 'expected' => '123456789'],
            'Surrounded by whitespace' => ['value' => "\t123456789\n", 'expected' => '123456789'],
            'Prefix 01'                => ['value' => '01-0000001', 'expected' => '010000001'],
            'Prefix 06'                => ['value' => '06-0000001', 'expected' => '060000001'],
            'Prefix 10'                => ['value' => '10-0000001', 'expected' => '100000001'],
            'Prefix 16'                => ['value' => '16-0000001', 'expected' => '160000001'],
            'Prefix 20'                => ['value' => '20-0000001', 'expected' => '200000001'],
            'Prefix 27'                => ['value' => '27-0000001', 'expected' => '270000001'],
            'Prefix 30'                => ['value' => '30-0000001', 'expected' => '300000001'],
            'Prefix 39'                => ['value' => '39-0000001', 'expected' => '390000001'],
            'Prefix 40'                => ['value' => '40-0000001', 'expected' => '400000001'],
            'Prefix 48'                => ['value' => '48-0000001', 'expected' => '480000001'],
            'Prefix 50'                => ['value' => '50-0000001', 'expected' => '500000001'],
            'Prefix 59'                => ['value' => '59-0000001', 'expected' => '590000001'],
            'Prefix 60'                => ['value' => '60-0000001', 'expected' => '600000001'],
            'Prefix 68'                => ['value' => '68-0000001', 'expected' => '680000001'],
            'Prefix 71'                => ['value' => '71-0000001', 'expected' => '710000001'],
            'Prefix 77'                => ['value' => '77-0000001', 'expected' => '770000001'],
            'Prefix 80'                => ['value' => '80-0000001', 'expected' => '800000001'],
            'Prefix 88'                => ['value' => '88-0000001', 'expected' => '880000001'],
            'Prefix 90'                => ['value' => '90-0000001', 'expected' => '900000001'],
            'Prefix 95'                => ['value' => '95-0000001', 'expected' => '950000001'],
            'Prefix 98'                => ['value' => '98-0000001', 'expected' => '980000001'],
            'Prefix 99'                => ['value' => '99-0000001', 'expected' => '990000001']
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
            'Prefix 00'                               => ['value' => '00-3456789'],
            'Prefix 07'                               => ['value' => '07-3456789'],
            'Prefix 09'                               => ['value' => '09-3456789'],
            'Prefix 17'                               => ['value' => '17-3456789'],
            'Prefix 19'                               => ['value' => '19-3456789'],
            'Prefix 28'                               => ['value' => '28-3456789'],
            'Prefix 29'                               => ['value' => '29-3456789'],
            'Prefix 49'                               => ['value' => '49-3456789'],
            'Prefix 69'                               => ['value' => '69-3456789'],
            'Prefix 70'                               => ['value' => '70-3456789'],
            'Prefix 78'                               => ['value' => '78-3456789'],
            'Prefix 79'                               => ['value' => '79-3456789'],
            'Prefix 89'                               => ['value' => '89-3456789'],
            'Prefix 96'                               => ['value' => '96-3456789'],
            'Prefix 97'                               => ['value' => '97-3456789']
        ];
    }

    public static function formattedValuesDataProvider(): array
    {
        return [
            'Regular'      => ['value' => '123456789', 'expected' => '12-3456789'],
            'Leading zero' => ['value' => '010000001', 'expected' => '01-0000001']
        ];
    }
}
