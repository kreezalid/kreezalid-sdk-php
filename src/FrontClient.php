<?php

declare(strict_types=1);

namespace Kreezalid;

use Kreezalid\Core\Address;
use Kreezalid\Core\Call;
use Kreezalid\Core\Connection;
use Kreezalid\Core\FrontSession;
use Kreezalid\Core\Http;
use Kreezalid\Core\Operation;
use Kreezalid\Core\Transport;
use Kreezalid\Exception\AuthenticationException;
use Kreezalid\Generated\Front\FrontApi;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * The Front API, for one member at a time: a buyer or a seller of the marketplace.
 *
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontClient extends FrontApi
{
    private readonly FrontSession $session;

    /**
     * @param TokenStore|null $tokenStore Keeps the member's tokens between requests: in
     *     memory by default. Give a store backed by the PHP session to keep a member signed
     *     in from one page to the next.
     * @param (callable(AuthenticationException): void)|null $onSessionExpired Runs when the
     *     API refuses the member's token and it cannot be renewed: send them back to the
     *     sign-in page.
     * @param string|null $storefrontKey Sent in `X-Storefront-Key` (`sfk_…`): an external
     *     front needs it.
     * @param string|null $serverSecret Sent in `X-Storefront-Secret` (`sfs_…`), it makes the
     *     API believe `$visitorIp`, sent in `X-Storefront-Visitor-IP`: rate limits and failed
     *     sign-ins are then counted per visitor. Take the address from your server, not from
     *     a header the visitor writes.
     * @param float|null $timeout Seconds before a request is abandoned, when the SDK builds
     *     the HTTP client (Guzzle or Symfony's). A client you pass keeps its own.
     * @param array<string, string> $headers Sent with every request.
     */
    public function __construct(
        string $baseUrl,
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
        $storefront = [];
        if ($storefrontKey !== null && $storefrontKey !== '') {
            $storefront['X-Storefront-Key'] = $storefrontKey;
        }
        if ($serverSecret !== null && $serverSecret !== '') {
            $storefront['X-Storefront-Secret'] = $serverSecret;
            if ($visitorIp !== null && $visitorIp !== '') {
                $storefront['X-Storefront-Visitor-IP'] = $visitorIp;
            }
        }
        $connection = new Connection($http->client, $http->requestFactory, $http->streamFactory, $maxRetries, $maxRetryWait, array_merge($headers, $storefront));
        $this->session = new FrontSession(
            new Transport(Address::of($baseUrl, self::BASE_PATH), $connection),
            $tokenStore ?? new MemoryTokenStore(),
            $onSessionExpired === null ? null : \Closure::fromCallable($onSessionExpired),
        );
        parent::__construct($this->session);
    }

    /**
     * When the member's access token expires, in seconds since the epoch; null when no
     * member is signed in or the API gave no lifetime.
     */
    public function sessionExpiresAt(): ?int
    {
        return $this->session->expiresAt();
    }

    /**
     * Renews the member's tokens now, before the access token expires. A call refused with
     * an expired token already renews on its own. True when renewed; false when no member
     * is signed in, or when the refresh token was refused, which ends the session and runs
     * `onSessionExpired`.
     */
    public function renewSession(): bool
    {
        return $this->session->renew();
    }

    /**
     * Calls an operation the SDK does not cover yet, with the same token, retries and
     * errors. `$path` is relative to the API: `/categories`, not `/front_api/v1/categories`.
     *
     * @param 'GET'|'POST'|'PUT'|'PATCH'|'DELETE' $method
     * @param array<string, mixed> $query
     * @param 'required'|'optional'|'none' $auth
     * @param RequestOptions $options
     */
    public function request(string $method, string $path, array $query = [], mixed $body = null, string $auth = 'optional', array $options = []): mixed
    {
        return $this->session->call(new Call('request', $method, $path, $auth, $query, $body), $options);
    }
}
