<?php

namespace SynergyWholesale\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use SynergyWholesale\Config;
use SynergyWholesale\SynergyWholesale;

class DomainsTest extends TestCase
{
    public function testCheckAvailabilityCallsCorrectAction(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['status' => 'OK', 'data' => ['available' => false]])),
        ]);
        $client = new Client(['handler' => HandlerStack::create($mock)]);

        $sdk = SynergyWholesale::create(new Config('rid', 'key', 'https://example.test/'), $client);
        $res = $sdk->domains()->checkAvailability('example.com');

        $this->assertFalse($res['data']['available']);
    }
}
