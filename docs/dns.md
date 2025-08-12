# DNS

Retrieve and update DNS zones.

## Get zone

```php
$res = $client->dns()->zoneGet('example.com');
```

Expected result:

```json
{
    "status": "OK",
    "data": {
        "domain": "example.com",
        "records": [
            { "type": "A", "name": "@", "value": "192.0.2.10", "ttl": 3600 },
            {
                "type": "MX",
                "name": "@",
                "value": "mail.example.com.",
                "priority": 10,
                "ttl": 3600
            }
        ]
    }
}
```

## Update zone

```php
$records = [
  [ 'type' => 'A',  'name' => '@', 'value' => '203.0.113.5', 'ttl' => 300 ],
  [ 'type' => 'TXT','name' => '@', 'value' => 'v=spf1 -all', 'ttl' => 300 ],
];
$res = $client->dns()->zoneUpdate('example.com', $records);
```

Expected result:

```json
{ "status": "OK", "data": { "updated": true } }
```

> The SDK serializes `$records` to JSON; ensure types and field names match the API’s expectations.
