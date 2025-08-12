# Synergy Wholesale PHP SDK (Unofficial)

Lightweight PHP client for the Synergy Wholesale API (domains, DNS, contacts, hosting). Framework-agnostic and PSR-4 autoloadable.

> Note: This SDK is community-maintained and not an official Synergy product. Please verify endpoint names and parameters against your latest Synergy docs.

## Install

This package can be installed with Composer. Until it's published to Packagist, add a path or VCS repository in your root composer.json:

```json
{
    "repositories": [{ "type": "path", "url": "../Synergy" }]
}
```

Then require it:

```bash
composer require craftysyntax/synergy-wholesale:dev-main
```

## Quick start

```php
use SynergyWholesale\SynergyWholesale;
use SynergyWholesale\Config;

$client = SynergyWholesale::create(
    new Config(
        resellerId: 'YOUR_RESELLER_ID',
        apiKey: 'YOUR_API_KEY',
        baseUri: 'https://api.synergywholesale.com/', // adjust if needed
    )
);

// Generic call (use action names from the docs)
$response = $client->call('DomainCheck', [
    'domain' => 'example.com'
]);

// Domain helpers
$available = $client->domains()->checkAvailability('example.com');
```

## Features

-   Small, dependency-light (Guzzle 7)
-   Simple `call($action, $params)` for any API action
-   Convenience services for common domain and DNS operations
-   Structured exceptions with helpful messages
-   PSR-3 logging support (optional)

## Configuration

```php
new Config(
  resellerId: '...',
  apiKey: '...',
  baseUri: 'https://api.synergywholesale.com/',
  timeout: 30.0,
  userAgent: 'synergywholesale-sdk-php/1.0',
  authParamMap: [
    // override if your credential param names differ
    'resellerId' => 'resellerID',
    'apiKey' => 'apiKey'
  ]
);
```

## Error handling

-   `AuthenticationException` – credential or permission issues
-   `ValidationException` – invalid or missing parameters
-   `HttpException` – non-2xx HTTP responses
-   `ApiException` – other API errors

## Testing

```bash
composer install
vendor/bin/phpunit
```

## Development

-   Run tests: `composer test`
-   Static analysis: `composer stan`
-   Lint (dry-run): `composer lint`
-   Auto-fix coding style: `composer fix`

CI workflow is provided in `.github/workflows/ci.yml` to run tests, static analysis, and coding standards across PHP versions 8.1–8.3.

## Notes

-   The SDK defaults to POST form-encoded requests and expects JSON responses. If your integration needs other formats, set additional params in `call()` (e.g., `format => 'json'`) as required by the Synergy docs.
-   Action names and parameter names may differ depending on your API version; use the generic `call()` method if a convenience method is missing.
