<?php

namespace SynergyWholesale\Resources;

use SynergyWholesale\Http\HttpClient;

class Contacts
{
    public function __construct(private readonly HttpClient $client)
    {
    }

    /**
     * @param array<string,mixed> $contact
     */
    public function create(array $contact): array
    {
        return $this->client->request('ContactCreate', $contact);
    }

    /**
     * @param array<string,mixed> $contact
     */
    public function update(string $contactId, array $contact): array
    {
        return $this->client->request('ContactUpdate', [ 'contactId' => $contactId ] + $contact);
    }
}
