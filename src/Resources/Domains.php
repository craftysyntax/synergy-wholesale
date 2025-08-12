<?php

namespace SynergyWholesale\Resources;

use SynergyWholesale\Http\HttpClient;

class Domains
{
    public function __construct(private readonly HttpClient $client)
    {
    }

    public function checkAvailability(string $domain): array
    {
        return $this->client->request('DomainCheck', [
            'domain' => $domain,
        ]);
    }

    public function info(string $domain): array
    {
        return $this->client->request('DomainInfo', [
            'domain' => $domain,
        ]);
    }

    /**
     * @param array{period:int,years?:int,contacts?:array,nameservers?:string[]} $options
     */
    public function register(string $domain, array $options): array
    {
        $payload = ['domain' => $domain] + $options;
        return $this->client->request('DomainRegister', $payload);
    }

    public function renew(string $domain, int $years): array
    {
        return $this->client->request('DomainRenew', [
            'domain' => $domain,
            'years' => $years,
        ]);
    }

    public function transfer(string $domain, string $authCode): array
    {
        return $this->client->request('DomainTransfer', [
            'domain' => $domain,
            'authcode' => $authCode,
        ]);
    }

    public function setNameservers(string $domain, array $nameservers): array
    {
        $params = ['domain' => $domain];
        foreach ($nameservers as $i => $ns) {
            $params['ns' . ($i + 1)] = $ns;
        }
        return $this->client->request('DomainUpdateNameservers', $params);
    }

    public function getNameservers(string $domain): array
    {
        return $this->client->request('DomainGetNameservers', [
            'domain' => $domain,
        ]);
    }

    public function lock(string $domain): array
    {
        return $this->client->request('DomainLock', [ 'domain' => $domain ]);
    }

    public function unlock(string $domain): array
    {
        return $this->client->request('DomainUnlock', [ 'domain' => $domain ]);
    }

    public function getAuthCode(string $domain): array
    {
        return $this->client->request('DomainGetAuthCode', [ 'domain' => $domain ]);
    }
}
