# Contributing

Thank you for considering contributing to Laravel Number to Words!

## Development Setup

1. Fork and clone the repository
2. Install dependencies: `composer install`
3. Run tests: `composer test`

## Coding Standards

- Follow PSR-12 coding style
- Add type hints where possible
- Keep methods focused and concise

## Adding New Languages

1. Create `resources/lang/{locale}/number.php`
2. Include: `digits`, `tens`, `hundred`, `exponents`, `currencies`
3. Add tests and update README.md

## Adding New Currencies

Add to relevant language files with pluralization support:

```php
'USD' => [
    'major' => ['singular' => 'dollar', 'plural' => 'dollars'],
    'minor' => ['singular' => 'cent', 'plural' => 'cents'],
],
```

## Pull Requests

- Create a feature branch
- Write tests for new features
- Ensure all tests pass
- Update documentation
