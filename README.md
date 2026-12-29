# Id Number

[![License](https://img.shields.io/badge/license-MIT-green)](https://github.com/tiny-blocks/id-number/blob/main/LICENSE)

Documentation: [tiny-blocks.github.io/id-number](https://tiny-blocks.github.io/id-number/)

* [Overview](#overview)
* [Installation](#installation)
* [How to use](#how-to-use)
    + [Creating](#creating)
        - [from](#from)
        - [tryFrom](#tryfrom)
    + [Creating by type](#creating-by-type)
        - [create](#create)
        - [tryCreate](#trycreate)
    + [Reading](#reading)
        - [type](#type)
        - [country](#country)
        - [isLegalPerson](#islegalperson)
        - [isNaturalPerson](#isnaturalperson)
    + [Comparing](#comparing)
        - [equals](#equals)
        - [hashCode](#hashcode)
    + [Converting](#converting)
        - [toString](#tostring)
        - [formatted](#formatted)
        - [masked](#masked)
        - [toJson](#tojson)
        - [JSON](#json)
* [FAQ](#faq)
* [License](#license)
* [Contributing](#contributing)

## Overview

Immutable value objects that validate, format, and mask the identification numbers of people and companies, organized by
issuing country. Each type of number is a class, so a method can require a `Cpf` instead of a string, and an instance is
always valid.

The classes live in `TinyBlocks\IdNumber\Countries`, in the namespace of their country, named after its ISO 3166-1
alpha-3 code. All of them implement `IdNumber`.

| Country       | Class          | Type           | Holder         | What is checked                       |
|---------------|----------------|----------------|----------------|---------------------------------------|
| Brazil        | `BRA\Cpf`      | `BRA_CPF`      | Natural person | 11 digits, 2 of them check digits     |
| Brazil        | `BRA\Cnpj`     | `BRA_CNPJ`     | Legal person   | 12 letters or digits, 2 check digits  |
| Brazil        | `BRA\Rg`       | `BRA_RG`       | Natural person | 5 to 14 characters                    |
| Brazil        | `BRA\Passport` | `BRA_PASSPORT` | Natural person | 2 letters and 6 digits                |
| United States | `USA\Ssn`      | `USA_SSN`      | Natural person | 9 digits, except those never assigned |
| United States | `USA\Itin`     | `USA_ITIN`     | Natural person | 9 digits, in the ranges in use        |
| United States | `USA\Ein`      | `USA_EIN`      | Legal person   | 9 digits, with a prefix in use        |
| United States | `USA\Passport` | `USA_PASSPORT` | Natural person | A letter and 8 digits, or 9 digits    |

Only a CPF and a CNPJ have a check digit that the library verifies, so a mistyped value of the others may be accepted.

## Installation

```bash
composer require tiny-blocks/id-number
```

## How to use

Create the number from what the person typed, store the canonical value, and display the formatted one.

```php
<?php

declare(strict_types=1);

use TinyBlocks\IdNumber\Countries\BRA\Cnpj;
use TinyBlocks\IdNumber\Countries\BRA\Cpf;
use TinyBlocks\IdNumber\Countries\USA\Ein;
use TinyBlocks\IdNumber\Countries\USA\Ssn;
use TinyBlocks\IdNumber\IdNumberType;

$cpf = Cpf::from(value: '280.012.389-38');

$cpf->toString();  # 28001238938
$cpf->formatted(); # 280.012.389-38

Cpf::tryFrom(value: '280.012.389-30'); # null
```

The short examples below use the same imports.

### Creating

Every class has the two methods below.

#### from

Creates the number from a value with or without separators, in any letter case. Spaces, periods, hyphens, and slashes
are removed, and so are tabs and line breaks around the value. Any other character is refused.

```php
Cnpj::from(value: '12.abc.345/01de-35')->toString(); # 12ABC34501DE35
```

Raises `TinyBlocks\IdNumber\Exceptions\InvalidIdNumber` when the value breaks the rule of the number. The exception has
the type in its `type` property, and its message does not show the value.

#### tryFrom

Does the same as [from](#from), and returns `null` when the value breaks the rule. Use it to validate input.

```php
Ssn::tryFrom(value: '666-12-3456'); # null
```

### Creating by type

`IdNumberType` is an enum with one case for each number of the [Overview](#overview). Use it when the type is only known
at runtime, such as in a form or when reading a stored number back. As in any PHP enum, `IdNumberType::from` raises
`ValueError` for an unknown code, and `IdNumberType::tryFrom` returns `null`.

#### create

Creates the number of that type, the same one its class creates.

```php
$number = IdNumberType::from('BRA_CPF')->create(value: '28001238938');
$number->formatted(); # 280.012.389-38
```

Raises `InvalidIdNumber` in the same cases as [from](#from).

#### tryCreate

Does the same as [create](#create), and returns `null` when the value breaks the rule.

```php
IdNumberType::USA_EIN->tryCreate(value: '00-1234567'); # null
```

### Reading

#### type

Returns the `IdNumberType`. Store its value next to the number when a field accepts more than one type.

```php
Ein::from(value: '12-3456789')->type()->value; # USA_EIN
```

#### country

Returns the issuing `Country`, of [tiny-blocks/country](https://github.com/tiny-blocks/country). `IdNumberType`
has the same method.

```php
Cpf::from(value: '28001238938')->country()->name();  # Brazil
IdNumberType::USA_SSN->country()->alpha3()->value;   # USA
```

#### isLegalPerson

Tells whether the number is one for legal persons, such as companies: a CNPJ or an EIN. `IdNumberType` has the same
method, for when there is no value yet.

```php
Cnpj::from(value: '12ABC34501DE35')->isLegalPerson(); # true
IdNumberType::BRA_CPF->isLegalPerson();               # false
```

#### isNaturalPerson

Tells whether the number is one for natural persons, that is, human beings. It is always the opposite of
[isLegalPerson](#islegalperson), and `IdNumberType` has it too.

```php
Cpf::from(value: '28001238938')->isNaturalPerson(); # true
```

### Comparing

#### equals

Tells whether two numbers have the same class and the same canonical value.

```php
$cpf = Cpf::from(value: '280.012.389-38');
$cpf->equals(other: Cpf::from(value: '28001238938')); # true
$cpf->equals(other: Cpf::from(value: '39053344705')); # false
```

#### hashCode

Returns the same text for equal numbers. Use it as an array key. Do not store it, since it is only guaranteed to be
the same within one process.

```php
$cpf = Cpf::from(value: '280.012.389-38');
$cpf->hashCode() === Cpf::from(value: '28001238938')->hashCode(); # true
```

### Converting

#### toString

Returns the canonical value, without separators. This is the one to store and to send.

```php
Ein::from(value: '12-3456789')->toString(); # 123456789
```

#### formatted

Returns the value to display. An RG and a passport have no national punctuation, so they give the same text as
[toString](#tostring).

```php
Cnpj::from(value: '12ABC34501DE35')->formatted(); # 12.ABC.345/01DE-35
Ssn::from(value: '123456789')->formatted();       # 123-45-6789
Ein::from(value: '123456789')->formatted();       # 12-3456789
```

#### masked

Returns the value to show on a screen or in a log without exposing it. An asterisk takes the place of each hidden
character.

```php
Cpf::from(value: '28001238938')->masked(); # ***.***.***-38
Ssn::from(value: '123456789')->masked();   # ***-**-6789
```

It shows the last two characters. An SSN, an ITIN, and an EIN show the last four digits, the
[rule of the tax authority](https://www.ecfr.gov/current/title-26/section-301.6109-4) of the United States.

#### toJson

Returns the canonical value between quotes, as `json_encode` writes it.

```php
Cpf::from(value: '280.012.389-38')->toJson(); # "28001238938"
```

#### JSON

`json_encode` writes a number as its canonical value. [tiny-blocks/mapper](https://github.com/tiny-blocks/mapper)
writes the same text and reads it back through [from](#from).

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

## FAQ

### 01. Does a valid number prove that it was issued?

No. Only the issuing authority can tell whether it was issued and to whom.

### 02. Why is the check digit of an RG not verified?

Each state of Brazil has its own rule, and the value does not tell the state. Store the state next to it when it
matters, because two states may issue the same number.

### 03. Can the library detect the type from the value?

No. The same nine digits can be a valid SSN and a valid EIN, so ask for the type together with the value.

### 04. Does a CNPJ or an EIN always belong to a company?

No. A person who runs a business alone may have one, and so may an association or an estate. `isLegalPerson` tells what
the type of number is for, not who is behind it.

## License

**Id Number** is licensed under [MIT](LICENSE).

## Contributing

Please follow the [contributing guidelines](https://github.com/tiny-blocks/.github/blob/main/CONTRIBUTING.md) to
contribute to the project.
