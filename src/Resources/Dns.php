<?php

namespace SynergyWholesale\Resources;

use SynergyWholesale\Http\HttpClient;

class Dns
{
    public function __construct(private readonly HttpClient $client)
    {
    }

    public function zoneGet(string $domain): array
    {
        return $this->client->request('DNSZoneGet', [ 'domain' => $domain ]);
    }

    /**
     * @param array<int,array{type:string,name:string,value:string,ttl?:int,priority?:int}> $records
     */
    public function zoneUpdate(string $domain, array $records): array
    {
        return $this->client->request('DNSZoneUpdate', [
            'domain' => $domain,
            'records' => json_encode($records, JSON_THROW_ON_ERROR),
        ]);
    }
}
