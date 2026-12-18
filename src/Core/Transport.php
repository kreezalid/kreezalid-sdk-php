<?php

declare(strict_types=1);

namespace Kreezalid\Core;

use Composer\InstalledVersions;
use Kreezalid\Exception\KreezalidException;
use Kreezalid\Exception\NetworkException;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\RequestInterface;

/**
 * Sends requests to one API: JSON in and out, errors thrown as KreezalidException, and a
 * new attempt after a 429 or a 503. Credentials are added by the caller.
 *
 * @internal
 *
 * @phpstan-import-type RequestOptions from Operation
 */
final class Transport
{
    private const RETRIED = [429, 503];

    public readonly string $baseUrl;

    private static ?string $userAgent = null;

    public function __construct(string $baseUrl, private readonly Connection $connection)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    /**
     * @param array<string, mixed> $query
     * @param mixed $body Null sends no body.
     * @param array<string, string> $headers
     * @param RequestOptions $options
     */
    public function send(string $method, string $path, array $query = [], mixed $body = null, array $headers = [], array $options = []): Response
    {
        $connection = $this->connection;
        $sent = ['Accept' => 'application/json', 'User-Agent' => self::userAgent()];
        $sent = array_merge($sent, $connection->headers, $headers, $options['headers'] ?? []);
        $content = null;
        if ($body !== null) {
            // An empty array is an empty object: no operation takes an empty list as its body.
            $content = $body === [] ? '{}' : json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
            $sent['Content-Type'] = 'application/json';
        }
        if ($method !== 'GET') {
            // The API refuses a write signed by its session cookie unless it comes with JSON
            // or this header: the guard against a form posted from another site.
            $sent['X-Requested-With'] = 'XMLHttpRequest';
        }
        $url = $this->url($path);
        $queryString = self::queryString($query);
        if ($queryString !== '') {
            $url .= (str_contains($url, '?') ? '&' : '?') . $queryString;
        }

        $attempt = 0;
        while (true) {
            $response = $this->exchange($this->request($method, $url, $sent, $content));
            if ($response->status >= 200 && $response->status < 300) {
                return $response;
            }
            $retryAfter = self::parseRetryAfter(self::header($response->headers, 'Retry-After'));
            $error = Errors::fromResponse($response->status, $response->headers, $response->body, $retryAfter);
            if (!in_array($response->status, self::RETRIED, true) || $attempt >= $connection->maxRetries) {
                throw $error;
            }
            $wait = $retryAfter ?? $this->backoff($attempt);
            if ($wait > $connection->maxRetryWait) {
                throw $error;
            }
            ($connection->sleep)((float) $wait);
            ++$attempt;
        }
    }

    public function url(string $path): string
    {
        return $this->baseUrl . (str_starts_with($path, '/') ? $path : '/' . $path);
    }

    /**
     * `key=value` pairs the platform reads back: a list as `key[]=a&key[]=b`, an array with
     * keys as `key[name]=value` (nested as deep as it goes), true and false as words, and
     * nothing for null.
     *
     * @param array<array-key, mixed> $query
     */
    public static function queryString(array $query): string
    {
        $pairs = [];
        $add = static function (string $key, mixed $value) use (&$add, &$pairs): void {
            if ($value === null) {
                return;
            }
            if (is_array($value)) {
                $list = array_is_list($value);
                foreach ($value as $name => $item) {
                    $add($list ? "{$key}[]" : "{$key}[{$name}]", $item);
                }

                return;
            }
            if (is_bool($value)) {
                $text = $value ? 'true' : 'false';
            } elseif (is_scalar($value) || $value instanceof \Stringable) {
                $text = (string) $value;
            } else {
                throw new \InvalidArgumentException("The query parameter {$key} is neither a scalar nor an array.");
            }
            $pairs[] = rawurlencode($key) . '=' . rawurlencode($text);
        };
        foreach ($query as $key => $value) {
            $add((string) $key, $value);
        }

        return implode('&', $pairs);
    }

    /**
     * `Retry-After` in seconds, given as a number of seconds or as a date.
     */
    public static function parseRetryAfter(?string $value, ?int $now = null): ?int
    {
        $text = trim($value ?? '');
        if ($text === '') {
            return null;
        }
        if (ctype_digit($text)) {
            return (int) $text;
        }
        $date = \DateTimeImmutable::createFromFormat(\DateTimeInterface::RFC7231, $text, new \DateTimeZone('UTC'));
        if ($date === false) {
            return null;
        }

        return max(0, $date->getTimestamp() - ($now ?? time()));
    }

    /**
     * @param array<string, list<string>> $headers
     */
    public static function header(array $headers, string $name): ?string
    {
        foreach ($headers as $key => $values) {
            if (strcasecmp($key, $name) === 0) {
                return $values[0] ?? null;
            }
        }

        return null;
    }

    /**
     * Seconds before attempt `$attempt + 1`, when the API did not say: 1, then 2, give or take a fifth.
     */
    private function backoff(int $attempt): float
    {
        return (2 ** $attempt) * (0.8 + 0.4 * ($this->connection->random)());
    }

    /**
     * @param array<string, string> $headers
     */
    private function request(string $method, string $url, array $headers, ?string $content): RequestInterface
    {
        $request = $this->connection->requestFactory->createRequest($method, $url);
        foreach ($headers as $name => $value) {
            $request = $request->withHeader($name, $value);
        }
        if ($content !== null) {
            $request = $request->withBody($this->connection->streamFactory->createStream($content));
        }

        return $request;
    }

    private function exchange(RequestInterface $request): Response
    {
        try {
            $response = $this->connection->client->sendRequest($request);
        } catch (ClientExceptionInterface $exception) {
            $url = (string) $request->getUri();
            // PSR-18 has no exception of its own for a timeout: each client words it.
            if (preg_match('/timed? ?out|timeout/i', $exception->getMessage()) === 1) {
                throw new NetworkException(0, 'timeout', "No response from {$url} in time.", null, [], $exception);
            }
            throw new NetworkException(0, 'connection_failed', "The request to {$url} failed: {$exception->getMessage()}", null, [], $exception);
        }

        $status = $response->getStatusCode();
        /** @var array<string, list<string>> $headers */
        $headers = $response->getHeaders();
        $text = (string) $response->getBody();
        $body = null;
        if ($text !== '') {
            if (str_contains(strtolower($response->getHeaderLine('Content-Type')), 'json')) {
                try {
                    $body = json_decode($text, true, 512, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
                } catch (\JsonException $exception) {
                    if ($status >= 200 && $status < 300) {
                        throw new KreezalidException($status, 'unexpected_response', 'The response announced JSON and is not.', $text, $headers, $exception);
                    }
                    $body = $text;
                }
            } else {
                $body = $text;
            }
        }

        return new Response($status, $headers, $body);
    }

    private static function userAgent(): string
    {
        if (self::$userAgent === null) {
            $version = null;
            if (class_exists(InstalledVersions::class) && InstalledVersions::isInstalled('kreezalid/sdk')) {
                $version = InstalledVersions::getPrettyVersion('kreezalid/sdk');
            }
            self::$userAgent = $version === null ? 'kreezalid-php' : 'kreezalid-php/' . ltrim($version, 'v');
        }

        return self::$userAgent;
    }
}
