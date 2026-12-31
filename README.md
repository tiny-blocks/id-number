# Id Number

[![License](https://img.shields.io/badge/license-MIT-green)](https://github.com/tiny-blocks/id-number/blob/main/LICENSE)

* [Overview](#overview)
* [Installation](#installation)
* [How to use](#how-to-use)
    + [IdNumber](#idnumber)
    + [Cpf](#cpf)
    + [Cnpj](#cnpj)
    + [Rg](#rg)
    + [BRA\Passport](#brapassport)
    + [Ssn](#ssn)
    + [Itin](#itin)
    + [Ein](#ein)
    + [USA\Passport](#usapassport)
    + [IdNumberType](#idnumbertype-1)
* [FAQ](#faq)
* [License](#license)
* [Contributing](#contributing)

## Overview

[Id Number](https://tiny-blocks.github.io/id-number/) validates, formats, and masks the identification numbers of people
and companies, organized by issuing country. Each type of number is an immutable class, so a method can require a `Cpf`
instead of a string, and an instance is always valid.

It covers the CPF, the CNPJ, the RG, and the passport of Brazil, and the SSN, the ITIN, the EIN, and the passport of the
United States. Only a CPF and a CNPJ have a check digit that the library verifies, so a mistyped value of the others may
be accepted.

## Installation

```bash
composer require tiny-blocks/id-number
```

## How to use

Create the number from what the person typed, store the canonical value, and display the formatted one.

```php
<?php

declare(strict_types=1);

use TinyBlocks\IdNumber\Countries\BRA\Cpf;

$cpf = Cpf::from(value: '280.012.389-38');

$cpf->toString();  # 28001238938
$cpf->formatted(); # 280.012.389-38

Cpf::tryFrom(value: '280.012.389-30'); # null
```

The classes of the numbers are in `TinyBlocks\IdNumber\Countries`, in the namespace of their country, named after its
ISO 3166-1 alpha-3 code: `BRA` and `USA`. [IdNumber](#idnumber) and [IdNumberType](#idnumbertype-1) are in
`TinyBlocks\IdNumber`. The short examples below use these names already imported.

The exceptions are in `TinyBlocks\IdNumber\Exceptions`.

### IdNumber

The interface of all the numbers, for the type of a parameter that accepts any of them. Each class below has all these
methods.

`json_encode` writes a number as its canonical value. [tiny-blocks/mapper](https://github.com/tiny-blocks/mapper) writes
the same text and reads it back through [IdNumber::from](#idnumberfrom).

```php
<?php

declare(strict_types=1);

use TinyBlocks\IdNumber\Countries\BRA\Cpf;
use TinyBlocks\Mapper\Mapper;

final readonly class Customer
{
    public function __construct(public Cpf $cpf)
    {
    }
}

$customer = Mapper::create()->toObject(type: Customer::class, source: '{"cpf":"280.012.389-38"}');

$customer->cpf->formatted(); # 280.012.389-38
json_encode($customer);      # {"cpf":"28001238938"}
```

#### IdNumber::from

Creates the number from a value with or without separators, in any letter case. Spaces, periods, hyphens, and slashes
are removed, and so are tabs and line breaks around the value. Any other character is refused.

```php
Cnpj::from(value: '12.abc.345/01de-35')->toString(); # 12ABC34501DE35
```

Raises `InvalidIdNumber` when the value breaks the rule of the number. The exception has the
[IdNumberType](#idnumbertype-1) in its `type` property. Neither its message nor the frames of this library in the stack
trace show the value.

#### IdNumber::tryFrom

Does the same as [IdNumber::from](#idnumberfrom), and returns `null` when the value breaks the rule. Use it to validate
input.

```php
Ssn::tryFrom(value: '666-12-3456'); # null
```

#### IdNumber::type

Returns the [IdNumberType](#idnumbertype-1). Store its value next to the number when a field accepts more than one type.

```php
Ein::from(value: '12-3456789')->type()->value; # USA_EIN
```

#### IdNumber::country

Returns the issuing `Country`, of [tiny-blocks/country](https://github.com/tiny-blocks/country).

```php
Cpf::from(value: '28001238938')->country()->name(); # Brazil
```

#### IdNumber::isLegalPerson

Tells whether the number is one for legal persons, such as companies: a CNPJ or an EIN.

```php
Cnpj::from(value: '12ABC34501DE35')->isLegalPerson(); # true
```

#### IdNumber::isNaturalPerson

Tells whether the number is one for natural persons, that is, human beings. It is always the opposite of
[IdNumber::isLegalPerson](#idnumberislegalperson).

```php
Cpf::from(value: '28001238938')->isNaturalPerson(); # true
```

#### IdNumber::equals

Tells whether two numbers have the same class and the same canonical value.

```php
$cpf = Cpf::from(value: '280.012.389-38');
$cpf->equals(other: Cpf::from(value: '28001238938')); # true
$cpf->equals(other: Cpf::from(value: '39053344705')); # false
```

#### IdNumber::hashCode

Returns the same text for equal numbers. Use it as an array key. Do not store it, since it is only guaranteed to be the
same within one process.

```php
$cpf = Cpf::from(value: '280.012.389-38');
$cpf->hashCode() === Cpf::from(value: '28001238938')->hashCode(); # true
```

#### IdNumber::toString

Returns the canonical value, without separators and in upper case. This is the one to store and to send.

```php
Ein::from(value: '12-3456789')->toString(); # 123456789
```

#### IdNumber::formatted

Returns the value to display, with the separators its country uses. An RG and a passport have no national punctuation,
so they give the same text as [IdNumber::toString](#idnumbertostring).

```php
Ssn::from(value: '123456789')->formatted(); # 123-45-6789
```

#### IdNumber::masked

Returns the value to show on a screen or in a log without exposing it. An asterisk takes the place of each hidden
character.

```php
Cpf::from(value: '28001238938')->masked(); # ***.***.***-38
Ssn::from(value: '123456789')->masked();   # ***-**-6789
```

It shows the last two characters. An SSN, an ITIN, and an EIN show the last four digits, the
[rule of the tax authority](https://www.ecfr.gov/current/title-26/section-301.6109-4) of the United States.

#### IdNumber::toJson

Returns the canonical value between quotes, as `json_encode` writes it.

```php
Cpf::from(value: '280.012.389-38')->toJson(); # "28001238938"
```

### Cpf

The taxpayer number of a natural person in Brazil, an [IdNumber](#idnumber). It has 11 digits, and 2 of them are check
digits. A number made of one repeated digit is refused.

```php
Cpf::from(value: '28001238938')->formatted(); # 280.012.389-38
Cpf::tryFrom(value: '111.111.111-11');        # null
```

### Cnpj

The taxpayer number of a legal person in Brazil, an [IdNumber](#idnumber). It has 12 letters or digits, and 2 check
digits. A number made only of zeros is refused.

```php
Cnpj::from(value: '12ABC34501DE35')->formatted(); # 12.ABC.345/01DE-35
```

### Rg

The number of the identity card that each state of Brazil issues to a natural person, an [IdNumber](#idnumber). It has 5
to 14 characters: up to two letters, the digits, and an optional `X` at the end. A number made only of zeros is refused.

```php
Rg::from(value: '12.345.678-X')->formatted(); # 12345678X
```

### BRA\Passport

The number of a passport of Brazil, for a natural person, an [IdNumber](#idnumber). It has 2 letters and 6 digits.

```php
<?php

declare(strict_types=1);

use TinyBlocks\IdNumber\Countries\BRA\Passport;

Passport::from(value: 'ab123456')->toString(); # AB123456
```

### Ssn

The social security number of a natural person in the United States, an [IdNumber](#idnumber). It has 9 digits, and the
numbers never assigned are refused:

* The ones that start with `000`, `666`, or `9`.
* The ones with `00` in the middle, or `0000` at the end.
* `078-05-1120` and `219-09-9999`, which were printed on sample cards.

```php
Ssn::tryFrom(value: '078-05-1120'); # null
```

### Itin

The taxpayer number of a natural person who cannot have an SSN in the United States, an [IdNumber](#idnumber). It has 9
digits, in the ranges in use: the first digit is `9`, and the fourth and the fifth go from 50 to 65, 70 to 88, 90 to 92,
or 94 to 99.

```php
Itin::from(value: '900700000')->formatted(); # 900-70-0000
```

### Ein

The taxpayer number of a legal person in the United States, an [IdNumber](#idnumber). It has 9 digits, and the first two
are a prefix in use by the tax authority.

```php
Ein::from(value: '123456789')->formatted(); # 12-3456789
Ein::tryFrom(value: '00-1234567');          # null
```

### USA\Passport

The number of a passport of the United States, for a natural person, an [IdNumber](#idnumber). It has a letter and 8
digits, or 9 digits. A number made only of zeros is refused.

```php
<?php

declare(strict_types=1);

use TinyBlocks\IdNumber\Countries\USA\Passport;

Passport::from(value: 'a12345678')->toString(); # A12345678
```

### IdNumberType

An enum with one case for each number. Use it when the type is only known at runtime, such as in a form or when reading
a stored number back.

| Case           | Class          | Holder         |
|----------------|----------------|----------------|
| `BRA_CPF`      | `Cpf`          | Natural person |
| `BRA_CNPJ`     | `Cnpj`         | Legal person   |
| `BRA_RG`       | `Rg`           | Natural person |
| `BRA_PASSPORT` | `BRA\Passport` | Natural person |
| `USA_SSN`      | `Ssn`          | Natural person |
| `USA_ITIN`     | `Itin`         | Natural person |
| `USA_EIN`      | `Ein`          | Legal person   |
| `USA_PASSPORT` | `USA\Passport` | Natural person |

The value of a case is the same text as its name. As in any PHP enum, `IdNumberType::from` raises `ValueError` for an
unknown code, and `IdNumberType::tryFrom` returns `null`.

#### IdNumberType::create

Creates the number of that type, the same one its class creates.

```php
$number = IdNumberType::from('BRA_CPF')->create(value: '28001238938');
$number->formatted(); # 280.012.389-38
```

Raises `InvalidIdNumber` in the same cases as [IdNumber::from](#idnumberfrom).

#### IdNumberType::tryCreate

Does the same as [IdNumberType::create](#idnumbertypecreate), and returns `null` when the value breaks the rule.

```php
IdNumberType::USA_EIN->tryCreate(value: '00-1234567'); # null
```

#### IdNumberType::country

Returns the issuing `Country`, when there is no value yet.

```php
IdNumberType::USA_SSN->country()->alpha3()->value; # USA
```

#### IdNumberType::isLegalPerson

Tells whether the numbers of this type are for legal persons.

```php
IdNumberType::BRA_CPF->isLegalPerson(); # false
```

#### IdNumberType::isNaturalPerson

Tells whether the numbers of this type are for natural persons. It is always the opposite of
[IdNumberType::isLegalPerson](#idnumbertypeislegalperson).

```php
IdNumberType::BRA_CPF->isNaturalPerson(); # true
IdNumberType::USA_EIN->isNaturalPerson(); # false
```

## FAQ

### 01. Does a valid number prove that it was issued?

No. Only the issuing authority can tell whether it was issued and to whom.

### 02. Why is the check digit of an RG not verified?

Each state of Brazil has its own rule, and the value does not tell the state. Store the state next to it when it
matters, because two states may issue the same number.

### 03. Can the library detect the type from the value?

No. The same nine digits can be a valid SSN and a valid EIN, so ask for the type together with the value.

### 04. Does a CNPJ or an EIN always belong to a company?

No. A person who runs a business alone may have one, and so may an association or an estate.
[IdNumber::isLegalPerson](#idnumberislegalperson) tells what the type of number is for, not who is behind it.

## License

**Id Number** is licensed under [MIT](LICENSE).

## Contributing

Please follow the [contributing guidelines](https://github.com/tiny-blocks/.github/blob/main/CONTRIBUTING.md) to
contribute to the project.
