<?php

declare(strict_types=1);

namespace TinyBlocks\IdNumber;

use SensitiveParameter;
use TinyBlocks\Country\Alpha3Code;
use TinyBlocks\Country\Country;
use TinyBlocks\IdNumber\Countries\BRA;
use TinyBlocks\IdNumber\Countries\USA;
use TinyBlocks\IdNumber\Exceptions\InvalidIdNumber;

/**
 * Type of identification number, for the places that only know it at runtime.
 *
 * <p>Its value starts with the ISO 3166-1 alpha-3 code of the issuing country, because two countries may use the same
 * name for different numbers.</p>
 *
 * @see https://www.iso.org/iso-3166-country-codes.html
 */
enum IdNumberType: string
{
    private const array CLASSES = [
        'BRA_RG'       => BRA\Rg::class,
        'BRA_CPF'      => BRA\Cpf::class,
        'USA_EIN'      => USA\Ein::class,
        'USA_SSN'      => USA\Ssn::class,
        'BRA_CNPJ'     => BRA\Cnpj::class,
        'USA_ITIN'     => USA\Itin::class,
        'BRA_PASSPORT' => BRA\Passport::class,
        'USA_PASSPORT' => USA\Passport::class
    ];
    private const array LEGAL_PERSONS = ['USA_EIN' => true, 'BRA_CNPJ' => true];
    private const int COUNTRY_CODE_LENGTH = 3;

    case BRA_RG = 'BRA_RG';
    case BRA_CPF = 'BRA_CPF';
    case USA_EIN = 'USA_EIN';
    case USA_SSN = 'USA_SSN';
    case BRA_CNPJ = 'BRA_CNPJ';
    case USA_ITIN = 'USA_ITIN';
    case BRA_PASSPORT = 'BRA_PASSPORT';
    case USA_PASSPORT = 'USA_PASSPORT';

    /**
     * Creates an IdNumber of this type from its value, with or without separators.
     *
     * @param string $value The value of the number (e.g. '280.012.389-38' for a CPF).
     * @return IdNumber The created number, an instance of the class of this type.
     * @throws InvalidIdNumber If the value breaks the rule of this type.
     */
    public function create(#[SensitiveParameter] string $value): IdNumber
    {
        return ($this->tryCreate(value: $value) ?? throw new InvalidIdNumber(type: $this));
    }

    /**
     * Returns the issuing country.
     *
     * @return Country The country that issues the numbers of this type.
     */
    public function country(): Country
    {
        $code = substr($this->value, 0, self::COUNTRY_CODE_LENGTH);

        return Country::from(code: Alpha3Code::from($code));
    }

    /**
     * Creates an IdNumber of this type from its value, or null when the value is not valid.
     *
     * @param string $value The value of the number (e.g. '280.012.389-38' for a CPF).
     * @return IdNumber|null The created number, or null when the value breaks the rule of this type.
     */
    public function tryCreate(#[SensitiveParameter] string $value): ?IdNumber
    {
        $class = self::CLASSES[$this->value];

        return $class::tryFrom(value: $value);
    }

    /**
     * Tells whether the numbers of this type belong to legal persons, such as companies.
     *
     * @return bool True when the type is one for legal persons, false otherwise.
     */
    public function isLegalPerson(): bool
    {
        return isset(self::LEGAL_PERSONS[$this->value]);
    }

    /**
     * Tells whether the numbers of this type belong to natural persons, that is, human beings.
     *
     * @return bool True when the type is one for natural persons, false otherwise.
     */
    public function isNaturalPerson(): bool
    {
        return !$this->isLegalPerson();
    }
}
