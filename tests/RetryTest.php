<?php

namespace SynergyWholesale\Tests;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use SynergyWholesale\Config;
use SynergyWholesale\Http\HttpClient;

class RetryTest extends TestCase
{
    public function testRetriesOnServerErrorThenSucceeds(): void
    {
        $mock = new MockHandler([
            new Response(500, [], 'Internal Error'),
            new Response(503, [], 'Service Unavailable'),
            new Response(200, [], json_encode(['status' => 'OK', 'data' => ['hello' => 'world']]))
        ]);
        $stack = HandlerStack::create($mock);

        $config = new Config('rid', 'key', 'https://example.test/');
        $http = new HttpClient($config, null, $stack);
        $res = $http->request('Ping', []);

        $this->assertSame('OK', $res['status']);
        $this->assertSame('world', $res['data']['hello']);
    }
}
