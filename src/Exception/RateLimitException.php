<?php

declare(strict_types=1);

namespace Kreezalid\Exception;

/**
 * 429: too many requests.
 */
final class RateLimitException extends KreezalidException
{
    /**
     * @param array<string, list<string>> $headers
     */
    public function __construct(
        int $status,
        string $errorCode,
        string $message,
        mixed $body = null,
        array $headers = [],
        private readonly ?int $retryAfter = null,
    ) {
        parent::__construct($status, $errorCode, $message, $body, $headers);
    }

    /** Seconds to wait before the next request, when the API said. */
    public function getRetryAfter(): ?int
    {
        return $this->retryAfter;
    }
}
