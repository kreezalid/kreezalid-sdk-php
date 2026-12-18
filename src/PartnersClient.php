<?php

declare(strict_types=1);

namespace Kreezalid;

use Kreezalid\Core\Address;
use Kreezalid\Core\Call;
use Kreezalid\Core\Connection;
use Kreezalid\Core\Http;
use Kreezalid\Core\KeyCaller;
use Kreezalid\Core\Operation;
use Kreezalid\Core\Transport;
use Kreezalid\Generated\Partners\PartnersApi;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * The Partners API, for one seller, with the key and secret of their account.
 *
 * @phpstan-import-type RequestOptions from Operation
 */
class PartnersClient extends PartnersApi
{
    private readonly KeyCaller $caller;

    /**
     * @param float|null $timeout Seconds before a request is abandoned, when the SDK builds
     *     the HTTP client (Guzzle or Symfony's). A client you pass keeps its own.
     * @param array<string, string> $headers Sent with every request.
     */
    public function __construct(
        string $baseUrl,
        string $key,
        string $secret,
        int $maxRetries = 2,
        float $maxRetryWait = 60.0,
        ?float $timeout = 30.0,
        array $headers = [],
        ?ClientInterface $httpClient = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
    ) {
        $http = Http::create($httpClient, $requestFactory, $streamFactory, $timeout);
        $connection = new Connection($http->client, $http->requestFactory, $http->streamFactory, $maxRetries, $maxRetryWait, $headers);
        $this->caller = new KeyCaller(new Transport(Address::of($baseUrl, self::BASE_PATH), $connection), $key, $secret);
        parent::__construct($this->caller);
    }

    /**
     * Calls an operation the SDK does not cover yet, with the same credentials, retries and
     * errors. `$path` is relative to the API: `/stores`, not `/api/partners/v1/stores`.
     *
     * @param 'GET'|'POST'|'PUT'|'PATCH'|'DELETE' $method
     * @param array<string, mixed> $query
     * @param RequestOptions $options
     */
    public function request(string $method, string $path, array $query = [], mixed $body = null, array $options = []): mixed
    {
        return $this->caller->call(new Call('request', $method, $path, 'required', $query, $body), $options);
    }
}
