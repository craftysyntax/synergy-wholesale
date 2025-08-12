# Error handling

The SDK throws specific exceptions depending on the failure type:

-   AuthenticationException – invalid credentials or permissions
-   ValidationException – missing/invalid parameters
-   HttpException – non-2xx HTTP status or transport errors
-   ApiException – other API-level errors

Example:

```php
use SynergyWholesale\Exceptions\{AuthenticationException, ValidationException, HttpException, ApiException};

try {
    $client->domains()->register('example.com', ['period' => 1]);
} catch (AuthenticationException $e) {
    // credentials or auth issue
} catch (ValidationException $e) {
    // parameter issue
} catch (HttpException $e) {
    // network/HTTP error
} catch (ApiException $e) {
    // other API error
}
```

Example error response surfaces as exception message and code when available.
