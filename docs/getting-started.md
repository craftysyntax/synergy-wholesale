# Getting started

```php
use SynergyWholesale\SynergyWholesale;
use SynergyWholesale\Config;

$client = SynergyWholesale::create(
    new Config(
        resellerId: 'YOUR_RESELLER_ID',
        apiKey: 'YOUR_API_KEY',
    )
);

// Generic API call (use action names from your Synergy docs)
$response = $client->call('DomainCheck', [ 'domain' => 'example.com' ]);
```

Example expected result (JSON):

```json
{
    "status": "OK",
    "data": {
        "domain": "example.com",
        "available": true
    }
}
```

If the API returns non-JSON, the SDK returns a structure like:

```json
{ "status": "unknown", "raw": "...raw text..." }
```
