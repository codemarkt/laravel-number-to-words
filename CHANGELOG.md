# Changelog

All notable changes to `laravel-number-to-words` will be documented in this file.

## 1.0.0 - 2025-11-18

### Added
- Initial release
- Multi-language support (Turkish, English)
- Multi-currency support (TRY, USD, EUR, GBP)
- **Smart pluralization** for currency units (e.g., "1 dollar" vs "2 dollars")
- Flexible input parsing (handles Turkish/English number formats)
- Customizable output formatting (case, separators)
- Helper functions (`number_to_words`, `number_to_currency_words`)
- Comprehensive test coverage (43 tests, 66 assertions)
- GitHub Actions CI/CD workflow
- PSR-12 coding standards
- Laravel auto-discovery support

### Features
- Fail-safe design (never throws exceptions)
- Locale fallback support
- Backward compatible pluralization system
- Support for numbers up to quadrillions
- Currency minor units (cents, kuruş, etc.)

