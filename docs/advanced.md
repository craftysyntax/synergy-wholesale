# Advanced usage

## Logging

Pass a PSR-3 logger via Config to capture request/response metadata (API key redacted in logs):

```php
$config = new Config('RID','KEY', logger: $logger);
```

## Retries

The HTTP client retries on 429 and 5xx errors and on connection failures with exponential backoff and jitter (default max 3 attempts).

## Custom HTTP handler

Inject a custom handler stack (e.g., for testing):

```php
use GuzzleHttp\HandlerStack;
$stack = HandlerStack::create();
$client = new SynergyWholesale($config, null, $stack);
```

## Generic calls

You can make any API call with action names from your Synergy docs:

```php
$res = $client->call('SomeAction', ['param1' => 'value']);
```
