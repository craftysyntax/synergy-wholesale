# FAQ

## Is this official?

No. This is a community-maintained SDK.

## Which PHP versions are supported?

PHP 8.0 and above.

## How do I add a new action not covered by helpers?

Use `$client->call('ActionName', [...])` with parameters from your API docs.

## How do I change credential parameter names?

Override via `Config->authParamMap`.

## How can I log requests?

Provide a PSR-3 logger in `Config`.
