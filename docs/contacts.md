# Contacts

Create and update contact handles.

## Create

```php
$contact = [
  'name' => 'Jane Smith',
  'email' => 'jane@example.com',
  'address' => '1 Main St',
  'city' => 'Melbourne',
  'country' => 'AU'
];
$res = $client->contacts()->create($contact);
```

Expected result:

```json
{ "status": "OK", "data": { "contactId": "C-100200" } }
```

## Update

```php
$updates = [ 'email' => 'new-email@example.com' ];
$res = $client->contacts()->update('C-100200', $updates);
```

Expected result:

```json
{ "status": "OK", "data": { "contactId": "C-100200", "updated": true } }
```
