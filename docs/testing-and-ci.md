# Testing and CI

## Local tests

```bash
composer install
vendor/bin/phpunit
```

## Static analysis and style

```bash
composer stan
composer lint
composer fix   # applies fixes
```

## Continuous Integration

A GitHub Actions workflow is included at `.github/workflows/ci.yml`. It runs:

-   PHPUnit across PHP 8.1–8.3
-   PHPStan analysis
-   PHP-CS-Fixer dry-run
