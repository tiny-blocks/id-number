<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber;

use JsonSerializable;
use SensitiveParameter;
use TinyBlocks\Country\Country;
use TinyBlocks\IdNumber\Exceptions\InvalidIdNumber;
use TinyBlocks\Vo\ValueObject;

/**
 * Valid identification number of a person or a company.
 *
 * <p>Each type of number is a class of its own, in the namespace of its country, named after the ISO 3166-1 alpha-3
 * code. A valid number follows the rule of its country, which does not prove that it was issued.</p>
 *
 * @see https://www.iso.org/iso-3166-country-codes.html
 */
interface IdNumber extends ValueObject, JsonSerializable
{
    /**
     * Creates an IdNumber from its value, with or without separators, in any letter case.
     *
     * @param string $value The value of the number (e.g. '280.012.389-38' for a CPF).
     * @return static The created number.
     * @throws InvalidIdNumber If the value breaks the rule of the number, which its class describes.
     */
    public static function from(#[SensitiveParameter] string $value): static;

    /**
     * Creates an IdNumber from its value, or null when the value breaks the rule of the number.
     *
     * @param string $value The value of the number (e.g. '280.012.389-38' for a CPF).
     * @return static|null The created number, or null when the value is refused.
     */
    public static function tryFrom(#[SensitiveParameter] string $value): ?static;

    /**
     * Returns the type.
     *
     * @return IdNumberType The type of the number.
     */
    public function type(): IdNumberType;

    /**
     * Returns the IdNumber as its display form with characters hidden, for a screen or a log.
     *
     * <p>It shows the last two characters, or the last four digits when the country has that rule.</p>
     *
     * @return string The display form, with an asterisk in the place of each hidden character.
     */
    public function masked(): string;

    /**
     * Returns the IdNumber as JSON, the form <code>json_encode</code> and the mapper write.
     *
     * @return string The canonical value as a JSON string, quotes included.
     */
    public function toJson(): string;

    /**
     * Returns the issuing country.
     *
     * @return Country The country that issues the number.
     */
    public function country(): Country;

    /**
     * Returns the IdNumber as its canonical value, the one to store.
     *
     * @return string The value without separators, in upper case.
     */
    public function toString(): string;

    /**
     * Returns the IdNumber as its display form.
     *
     * @return string The value with the separators its country uses, if any.
     */
    public function formatted(): string;

    /**
     * Tells whether the number belongs to a legal person, such as a company.
     *
     * <p>The answer comes from the type. A person who runs a business alone may hold a number of this kind too.</p>
     *
     * @return bool True when the type is one for legal persons, false otherwise.
     */
    public function isLegalPerson(): bool;

    /**
     * Tells whether the number belongs to a natural person, that is, a human being.
     *
     * @return bool True when the type is one for natural persons, false otherwise.
     */
    public function isNaturalPerson(): bool;
}
