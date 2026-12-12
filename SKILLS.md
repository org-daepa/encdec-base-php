# Contributor skills

Use this guide when working on the Base encoder/decoder library.

## Understand the project

- The library is a small, dependency-free PHP byte-string encoder and decoder.
- `Daepa\Base\Base` is the public API. Its constructor accepts an ordered
  symbol string and an optional padding byte.
- `src/Traits/Encoder.php` and `src/Traits/Decoder.php` define method contracts;
  the implementation lives in `Base`.
- Tests are in `tests/BaseTest.php`. Keep changes and tests in the existing
  source and test layout.

## Preserve the encoding contract

- Treat input as bytes, not Unicode characters. Each symbol is one byte.
- The symbol set must have at least two unique bytes, and its length must be a
  power of two.
- Symbol order defines numeric values. Do not reorder or normalize symbols.
- `encode()` emits the symbol representation of the input bytes. `decode()`
  rejects symbols absent from the configured set with
  `InvalidArgumentException`.
- Padding is validated by the constructor, but `encode()` and `decode()` do not
  add or remove it. `pad()` and `unpad()` are protected helpers.
- Preserve binary safety, including null bytes and bytes above `0x7f`.

## Make and verify changes

- Preserve the `Daepa\Base\` PSR-4 namespace.
- The package declares PHP `^8.3`; check existing syntax and compatibility
  before introducing newer PHP features.
- Add focused PHPUnit cases for new or changed behavior. Prefer extending
  `tests/BaseTest.php`.
- Run `composer test` for code or test changes. Run `composer test-coverage`
  when coverage output is relevant.
- Do not commit `vendor/`, `.phpunit.cache/`, or generated `coverage/` files.
- Avoid dependency changes for changes that can be implemented with the
  existing PHP runtime.

## Keep documentation accurate

- Check `src/Base.php` and `tests/BaseTest.php` before documenting behavior.
- Distinguish the library's byte-level alphabet encoding from text encodings
  and from cryptographic or integrity protections; it provides no encryption.
- Keep `README.md`, `llms.txt`, and `llms-full.txt` consistent when public
  behavior or supported workflows change.
