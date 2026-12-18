<?php

declare(strict_types=1);

namespace Kreezalid\Core;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\HttpFactory as GuzzleFactory;
use Http\Discovery\Exception\NotFoundException as DiscoveryNotFound;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Symfony\Component\HttpClient\HttpClient as SymfonyHttpClient;
use Symfony\Component\HttpClient\Psr18Client as SymfonyClient;

/**
 * The HTTP client and the PSR-17 factories of a client of the SDK.
 *
 * @internal
 */
final class Http
{
    private function __construct(
        public readonly ClientInterface $client,
        public readonly RequestFactoryInterface $requestFactory,
        public readonly StreamFactoryInterface $streamFactory,
    ) {
    }

    /**
     * The client the application passes, or one the SDK builds.
     *
     * PSR-18 has no setting for a timeout, nor for redirects. Symfony's client and Guzzle,
     * the SDK builds itself: with `$timeout`, and without following redirects, which would
     * carry the credentials to another address. Any other client found is used as it is.
     */
    public static function create(
        ?ClientInterface $client,
        ?RequestFactoryInterface $requestFactory,
        ?StreamFactoryInterface $streamFactory,
        ?float $timeout,
    ): self {
        $client ??= self::symfony($timeout) ?? self::guzzle($timeout) ?? self::discovered();
        try {
            $requestFactory ??= $client instanceof RequestFactoryInterface ? $client : self::guzzleFactory() ?? Psr17FactoryDiscovery::findRequestFactory();
            $streamFactory ??= $client instanceof StreamFactoryInterface ? $client : self::guzzleFactory() ?? Psr17FactoryDiscovery::findStreamFactory();
        } catch (DiscoveryNotFound $exception) {
            throw new \LogicException('No PSR-17 factory found to write requests: composer require nyholm/psr7, or pass requestFactory and streamFactory.', 0, $exception);
        }

        return new self($client, $requestFactory, $streamFactory);
    }

    private static function symfony(?float $timeout): ?ClientInterface
    {
        if (!class_exists(SymfonyClient::class) || !class_exists(SymfonyHttpClient::class)) {
            return null;
        }
        $options = ['max_redirects' => 0];
        if ($timeout !== null) {
            $options['timeout'] = $timeout;
            $options['max_duration'] = $timeout;
        }
        try {
            return new SymfonyClient(SymfonyHttpClient::create($options));
        } catch (\LogicException) {
            // Symfony's PSR-18 client needs a PSR-7 implementation next to it.
            return null;
        }
    }

    private static function guzzle(?float $timeout): ?ClientInterface
    {
        if (!class_exists(GuzzleClient::class) || !class_exists(GuzzleFactory::class)) {
            return null;
        }

        return new GuzzleClient(['timeout' => $timeout ?? 0, 'allow_redirects' => false, 'http_errors' => false]);
    }

    private static function guzzleFactory(): ?GuzzleFactory
    {
        return class_exists(GuzzleFactory::class) ? new GuzzleFactory() : null;
    }

    private static function discovered(): ClientInterface
    {
        try {
            return Psr18ClientDiscovery::find();
        } catch (DiscoveryNotFound $exception) {
            throw new \LogicException('No PSR-18 HTTP client found: composer require guzzlehttp/guzzle, or pass your own client as httpClient.', 0, $exception);
        }
    }
}
