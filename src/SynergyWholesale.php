<?php

namespace SynergyWholesale;

use GuzzleHttp\ClientInterface;
use SynergyWholesale\Http\HttpClient;
use SynergyWholesale\Resources\Contacts;
use SynergyWholesale\Resources\Dns;
use SynergyWholesale\Resources\Domains;

class SynergyWholesale
{
    private HttpClient $http;
    private Domains $domains;
    private Dns $dns;
    private Contacts $contacts;

    public function __construct(private readonly Config $config, ?ClientInterface $http = null)
    {
        $this->http = new HttpClient($config, $http);
        $this->domains = new Domains($this->http);
        $this->dns = new Dns($this->http);
        $this->contacts = new Contacts($this->http);
    }

    public static function create(Config $config, ?ClientInterface $http = null): self
    {
        return new self($config, $http);
    }

    public function call(string $action, array $params = []): array
    {
        return $this->http->request($action, $params);
    }

    public function domains(): Domains
    {
        return $this->domains;
    }

    public function dns(): Dns
    {
        return $this->dns;
    }

    public function contacts(): Contacts
    {
        return $this->contacts;
    }
}
