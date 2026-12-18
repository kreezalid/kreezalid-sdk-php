<?php

declare(strict_types=1);

namespace Kreezalid\Core;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * What a client shares with every request it sends.
 *
 * @internal
 */
final class Connection
{
    /** @var \Closure(float): void */
    public readonly \Closure $sleep;

    /** @var \Closure(): float */
    public readonly \Closure $random;

    /**
     * @param int $maxRetries New attempts after a 429 or a 503.
     * @param float $maxRetryWait Longest wait in seconds before a new attempt. A
     *     `Retry-After` beyond it is not waited for: the exception is thrown at once. 60 is
     *     the API's per-minute window; a daily limit asks for hours.
     * @param array<string, string> $headers Sent with every request.
     * @param (\Closure(float): void)|null $sleep
     * @param (\Closure(): float)|null $random A number between 0 and 1.
     */
    public function __construct(
        public readonly ClientInterface $client,
        public readonly RequestFactoryInterface $requestFactory,
        public readonly StreamFactoryInterface $streamFactory,
        public readonly int $maxRetries = 2,
        public readonly float $maxRetryWait = 60.0,
        public readonly array $headers = [],
        ?\Closure $sleep = null,
        ?\Closure $random = null,
    ) {
        $this->sleep = $sleep ?? static function (float $seconds): void {
            usleep((int) round($seconds * 1_000_000));
        };
        $this->random = $random ?? static fn (): float => mt_rand() / mt_getrandmax();
    }
}
