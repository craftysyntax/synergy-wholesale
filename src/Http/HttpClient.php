<?php

namespace SynergyWholesale\Http;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\RequestOptions;
use Psr\Log\LoggerInterface;
use SynergyWholesale\Config;
use SynergyWholesale\Exceptions\ApiException;
use SynergyWholesale\Exceptions\AuthenticationException;
use SynergyWholesale\Exceptions\HttpException;
use SynergyWholesale\Exceptions\ValidationException;

class HttpClient
{
    private ClientInterface $http;
    private ?LoggerInterface $logger;

    public function __construct(private readonly Config $config, ?ClientInterface $http = null, ?HandlerStack $handlerStack = null)
    {
        if ($http) {
            $this->http = $http;
        } else {
            $handler = $handlerStack ?: HandlerStack::create();
            $handler->push($this->buildRetryMiddleware());
            $this->http = new GuzzleClient([
                'base_uri' => $config->baseUri,
                'timeout' => $config->timeout,
                'headers' => [
                    'User-Agent' => $config->userAgent,
                    'Accept' => 'application/json',
                ],
                'handler' => $handler,
            ]);
        }
        $this->logger = $config->logger;
    }

    /**
     * Perform a POST action to the API.
     *
     * @param string $action API action name (per Synergy docs)
     * @param array<string,mixed> $params Additional parameters
     * @return array<string,mixed>
     */
    public function request(string $action, array $params = []): array
    {
        $formParams = $this->buildFormParams($action, $params);
        try {
            if ($this->logger) {
                $safeParams = $formParams;
                if (isset($safeParams[$this->config->authParamMap['apiKey']])) {
                    $safeParams[$this->config->authParamMap['apiKey']] = '***';
                }
                $this->logger->debug('Synergy API request', [
                    'action' => $action,
                    'params' => $safeParams,
                ]);
            }

            $response = $this->http->request('POST', '', [
                RequestOptions::FORM_PARAMS => $formParams,
            ]);

            $status = $response->getStatusCode();
            $body = (string) $response->getBody();

            if ($status < 200 || $status >= 300) {
                throw new HttpException("HTTP $status: $body", $status);
            }

            $data = json_decode($body, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                // If API returns another format, surface raw body for now
                return [
                    'raw' => $body,
            'status' => 'unknown',
                ];
            }

            // Basic error mapping if response includes a status or code field
            if (isset($data['status']) && in_array($data['status'], ['ERROR', 'FAILED'], true)) {
                $code = isset($data['code']) ? (int) $data['code'] : 0;
                $message = $data['message'] ?? 'API error';
                if ($code === 401 || str_contains(strtolower($message), 'auth')) {
                    throw new AuthenticationException($message, $code);
                }
                if ($code === 400) {
                    throw new ValidationException($message, $code);
                }
                throw new ApiException($message, $code);
            }

            return $data;
        } catch (GuzzleException $e) {
            throw new HttpException($e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * @param array<string,mixed> $params
     * @return array<string,mixed>
     */
    private function buildFormParams(string $action, array $params): array
    {
        $auth = [
            $this->config->authParamMap['resellerId'] => $this->config->resellerId,
            $this->config->authParamMap['apiKey'] => $this->config->apiKey,
        ];

        // Many Synergy endpoints accept an action and response format; caller can override
        $defaults = [
            'action' => $action,
            'format' => 'json',
        ];

        return $auth + $defaults + $params;
    }

    private function buildRetryMiddleware(int $maxRetries = 3, int $baseDelayMs = 200): callable
    {
        $decider = function (
            int $retries,
            $request,
            $response = null,
            $exception = null
        ) use ($maxRetries): bool {
            if ($retries >= $maxRetries) {
                return false;
            }
            if ($response) {
                $status = $response->getStatusCode();
                if ($status === 429 || ($status >= 500 && $status < 600)) {
                    return true;
                }
            }
            if ($exception instanceof ConnectException) {
                return true;
            }
            return false;
        };

        $delay = function (int $retries) use ($baseDelayMs): int {
            return $this->computeBackoffMs($retries, $baseDelayMs);
        };

        return Middleware::retry($decider, $delay);
    }

    private function computeBackoffMs(int $attempt, int $baseDelayMs): int
    {
        $expo = $baseDelayMs * (2 ** ($attempt - 1));
        $jitter = random_int(0, (int) floor($expo * 0.2));
        return $expo + $jitter;
    }
}
