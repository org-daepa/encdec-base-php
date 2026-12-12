# Repository guidance

- Keep changes focused on the Base encoder/decoder library, its tests, and
  directly related documentation.
- The Composer runtime constraint is PHP `^8.3`; avoid relying on syntax or
  APIs newer than the supported runtime unless the package requirement is
  intentionally changed.
- Preserve the existing PSR-4 namespace, `Daepa\Base\`, and the current source
  and test layout.
- Treat inputs and alphabet entries as bytes, not Unicode code points.
- Preserve the public contract described in `README.md` and `llms-full.txt`.
- Add or update focused PHPUnit tests for behavior changes. Run
  `composer test`; run `composer test-coverage` when verifying coverage output.
- Do not commit generated files from `coverage/`, PHPUnit's cache, or `vendor/`.
- Keep `composer.lock` in sync when changing Composer dependencies.
- See `SKILLS.md` for contributor-specific implementation and validation
  guidance.
