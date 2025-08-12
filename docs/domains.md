# Domains

Convenience methods for common domain operations. Use `call()` for actions not covered here.

## Check availability

```php
$res = $client->domains()->checkAvailability('example.com');
```

Expected result:

```json
{ "status": "OK", "data": { "domain": "example.com", "available": true } }
```

## Domain info

```php
$res = $client->domains()->info('example.com');
```

Expected result:

```json
{
    "status": "OK",
    "data": {
        "domain": "example.com",
        "status": "active",
        "expiry": "2026-01-01",
        "nameservers": ["ns1.example.net", "ns2.example.net"]
    }
}
```

## Register

```php
$res = $client->domains()->register('example.com', [
  'period' => 1, // years (adjust per docs)
  'contacts' => [
    'registrant' => [
      'name' => 'John Doe',
      'email' => 'john@example.com',
      "country" => "AU"
    ]
  ],
  'nameservers' => ['ns1.example.net','ns2.example.net']
]);
```

Expected result:

```json
{ "status": "OK", "data": { "orderId": "12345", "domain": "example.com" } }
```

## Renew

```php
$res = $client->domains()->renew('example.com', 1);
```

Expected result:

```json
{ "status": "OK", "data": { "domain": "example.com", "expiry": "2027-01-01" } }
```

## Transfer

```php
$res = $client->domains()->transfer('example.com', 'AUTH-CODE-123');
```

Expected result:

```json
{
    "status": "OK",
    "data": { "domain": "example.com", "transferStatus": "pending" }
}
```

## Nameservers

Set nameservers:

```php
$res = $client->domains()->setNameservers('example.com', ['ns1.example.net','ns2.example.net']);
```

Get nameservers:

```php
$res = $client->domains()->getNameservers('example.com');
```

Expected result:

```json
{
    "status": "OK",
    "data": { "nameservers": ["ns1.example.net", "ns2.example.net"] }
}
```

## Lock/Unlock

```php
$client->domains()->lock('example.com');
$client->domains()->unlock('example.com');
```

## Get Auth Code

```php
$res = $client->domains()->getAuthCode('example.com');
```

Expected result:

```json
{ "status": "OK", "data": { "authCode": "ABCD-1234" } }
```

> Exact parameter names and semantics may vary; consult your Synergy API documentation for the authoritative contract.
