<?php

namespace SynergyWholesale;

use Psr\Log\LoggerInterface;

class Config
{
    public function __construct(
        public readonly string $resellerId,
        public readonly string $apiKey,
        public readonly string $baseUri = 'https://api.synergywholesale.com/',
        public readonly float $timeout = 30.0,
        public readonly ?LoggerInterface $logger = null,
        public readonly string $userAgent = 'synergywholesale-sdk-php/1.0',
        /**
         * @var array{resellerId?:string,apiKey?:string}
         * Allows remapping of credential param names used in the API (e.g., resellerID/apiKey).
         */
        public readonly array $authParamMap = [
            'resellerId' => 'resellerID',
            'apiKey' => 'apiKey',
        ],
    ) {
    }

    public static function fromEnv(): self
    {
        $resellerId = getenv('SYNERGY_RESELLER_ID') ?: '';
        $apiKey = getenv('SYNERGY_API_KEY') ?: '';
        $baseUri = getenv('SYNERGY_BASE_URI') ?: 'https://api.synergywholesale.com/';
        $timeout = (float) (getenv('SYNERGY_TIMEOUT') ?: 30);
        return new self($resellerId, $apiKey, $baseUri, $timeout);
    }
}
