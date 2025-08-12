# Installation

Until the package is published to Packagist, use a local path repository in your application's composer.json.

1. Add repository:

```json
{
    "repositories": [{ "type": "path", "url": "../Synergy" }]
}
```

2. Require the package:

```bash
composer require craftysyntax/synergy-wholesale:dev-main
```

3. Autoload (Composer autoload will be generated automatically):

```php
require 'vendor/autoload.php';
```
