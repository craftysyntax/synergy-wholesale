<?php

namespace SynergyWholesale\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use SynergyWholesale\Config;
use SynergyWholesale\Http\HttpClient;

class HttpClientTest extends TestCase
{
    public function testRequestReturnsDecodedJson(): void
    {
        $mock = new MockHandler([
            new Response(200, [], json_encode(['status' => 'OK', 'data' => ['available' => true]])),
        ]);
        $client = new Client(['handler' => HandlerStack::create($mock)]);

        $config = new Config('rid', 'key', 'https://example.test/');
        $http = new HttpClient($config, $client);
        $res = $http->request('DomainCheck', ['domain' => 'example.com']);

        $this->assertSame('OK', $res['status']);
        $this->assertTrue($res['data']['available']);
    }

    public function testNonJsonReturnsRaw(): void
    {
        $mock = new MockHandler([
            new Response(200, [], 'OK some text'),
        ]);
        $client = new Client(['handler' => HandlerStack::create($mock)]);

        $config = new Config('rid', 'key', 'https://example.test/');
        $http = new HttpClient($config, $client);
        $res = $http->request('Ping', []);

        $this->assertSame('unknown', $res['status']);
        $this->assertSame('OK some text', $res['raw']);
    }
}
