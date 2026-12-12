# Base encoder/decoder

A small PHP library for encoding and decoding byte strings using custom
power-of-two symbol sets.

## Requirements

- PHP 8.3 or later

## Installation

```sh
composer require daepa/encdec-base
```

## Usage

Create a `Base` instance with the symbols in the order they represent values.
The symbol count must be a power of two, and each symbol must be unique.

```php
use Daepa\Base\Base;

$hex = new Base('0123456789ABCDEF');
$encoded = $hex->encode('hello');

echo $encoded; // 68656C6C6F
echo $hex->decode($encoded); // hello
```

`encode()` and `decode()` operate on byte strings, so binary input is supported.
An optional padding character can be supplied to the constructor; the character
must be one byte and must not be in the symbol set. Encoding and decoding do
not automatically add or remove padding.

## Development

Install the development dependencies and run the test suite:

```sh
composer install
composer test
```

To run tests and produce text, Clover, and HTML coverage reports:

```sh
composer test-coverage
```

The reports are written to `coverage/`. PHPUnit 13, used by this project,
requires PHP 8.4 or later to run the development test suite.

GitHub Actions runs the coverage-enabled test suite on pushes and pull requests.
To prevent merges when the check fails, configure the repository's branch
protection or ruleset to require the **Tests with coverage** check.

## AI and contributor references

- [Contributor skills](SKILLS.md): repository-specific implementation and
  validation guidance.
- [LLM project index](llms.txt): concise project facts and links.
- [Full LLM project guide](llms-full.txt): detailed API and behavior reference.
