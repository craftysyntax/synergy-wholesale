<?php

require __DIR__ . '/../vendor/autoload.php';

use SynergyWholesale\Config;
use SynergyWholesale\SynergyWholesale;

$config = new Config(
    resellerId: getenv('SYNERGY_RESELLER_ID') ?: 'your-reseller-id',
    apiKey: getenv('SYNERGY_API_KEY') ?: 'your-api-key',
);

$sw = SynergyWholesale::create($config);

try {
    $check = $sw->domains()->checkAvailability('example.com');
    print_r($check);

    // Generic call if you know the exact action name from docs
    $raw = $sw->call('DomainInfo', ['domain' => 'example.com']);
    print_r($raw);
} catch (Throwable $e) {
    fwrite(STDERR, "Error: {$e->getMessage()}\n");
    exit(1);
}
