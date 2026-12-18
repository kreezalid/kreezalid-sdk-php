<?php

declare(strict_types=1);

namespace Kreezalid;

use Kreezalid\Core\Http;
use Kreezalid\Exception\AuthenticationException;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * One client per marketplace, with a namespace per API, over one HTTP client.
 *
 * @property-read AdminClient $admin The Admin API. Needs `admin: ['key' => …, 'secret' => …]`.
 * @property-read PartnersClient $partners The Partners API. Needs `partners: ['key' => …, 'secret' => …]`.
 */
final class Kreezalid
{
    public readonly FrontClient $front;

    private readonly ?AdminClient $adminClient;

    private readonly ?PartnersClient $partnersClient;

    /**
     * @param array{key: string, secret: string}|null $admin An administrator's key and secret.
     * @param array{key: string, secret: string}|null $partners The key and secret of a seller account.
     * @param (callable(AuthenticationException): void)|null $onSessionExpired
     * @param array<string, string> $headers
     *
     * @see FrontClient::__construct() for the options of the Front API and the timeout.
     */
    public function __construct(
        string $baseUrl,
        ?array $admin = null,
        ?array $partners = null,
        ?TokenStore $tokenStore = null,
        ?callable $onSessionExpired = null,
        ?string $storefrontKey = null,
        ?string $serverSecret = null,
        ?string $visitorIp = null,
        int $maxRetries = 2,
        float $maxRetryWait = 60.0,
        ?float $timeout = 30.0,
        array $headers = [],
        ?ClientInterface $httpClient = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
    ) {
        $http = Http::create($httpClient, $requestFactory, $streamFactory, $timeout);
        $this->front = new FrontClient(
            $baseUrl,
            tokenStore: $tokenStore,
            onSessionExpired: $onSessionExpired,
            storefrontKey: $storefrontKey,
            serverSecret: $serverSecret,
            visitorIp: $visitorIp,
            maxRetries: $maxRetries,
            maxRetryWait: $maxRetryWait,
            headers: $headers,
            httpClient: $http->client,
            requestFactory: $http->requestFactory,
            streamFactory: $http->streamFactory,
        );
        $this->adminClient = $admin === null ? null : new AdminClient(
            $baseUrl,
            $admin['key'],
            $admin['secret'],
            maxRetries: $maxRetries,
            maxRetryWait: $maxRetryWait,
            headers: $headers,
            httpClient: $http->client,
            requestFactory: $http->requestFactory,
            streamFactory: $http->streamFactory,
        );
        $this->partnersClient = $partners === null ? null : new PartnersClient(
            $baseUrl,
            $partners['key'],
            $partners['secret'],
            maxRetries: $maxRetries,
            maxRetryWait: $maxRetryWait,
            headers: $headers,
            httpClient: $http->client,
            requestFactory: $http->requestFactory,
            streamFactory: $http->streamFactory,
        );
    }

    public function __get(string $name): AdminClient|PartnersClient
    {
        return match ($name) {
            'admin' => $this->adminClient
                ?? throw new \LogicException("The admin namespace needs an administrator's key and secret: new Kreezalid(\$baseUrl, admin: ['key' => …, 'secret' => …])."),
            'partners' => $this->partnersClient
                ?? throw new \LogicException("The partners namespace needs a seller's key and secret: new Kreezalid(\$baseUrl, partners: ['key' => …, 'secret' => …])."),
            default => throw new \LogicException("Kreezalid has no {$name} namespace: front, admin and partners."),
        };
    }

    public function __isset(string $name): bool
    {
        return ($name === 'admin' && $this->adminClient !== null) || ($name === 'partners' && $this->partnersClient !== null);
    }
}
