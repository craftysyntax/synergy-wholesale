# Configuration

Create a `Config` with your credentials. You can also load from environment variables.

```php
use SynergyWholesale\Config;

$config = new Config(
    resellerId: 'YOUR_RESELLER_ID',
    apiKey: 'YOUR_API_KEY',
    baseUri: 'https://api.synergywholesale.com/', // adjust if needed
    timeout: 30.0,
    userAgent: 'synergywholesale-sdk-php/1.0',
    authParamMap: [
        'resellerId' => 'resellerID', // set to match your API param names
        'apiKey' => 'apiKey'
    ]
);
```

Environment variables:

-   `SYNERGY_RESELLER_ID`
-   `SYNERGY_API_KEY`
-   `SYNERGY_BASE_URI` (optional)
-   `SYNERGY_TIMEOUT` (optional, seconds)

```php
$config = Config::fromEnv();
```
