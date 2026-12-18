<?php

declare(strict_types=1);

namespace Kreezalid\Exception;

// Every failed call throws a KreezalidException. A program reads getErrorCode(), stable
// across versions; the message is written for a person and may change.

/**
 * A call to a Kreezalid API failed.
 */
class KreezalidException extends \RuntimeException
{
    /**
     * @param int $status The HTTP status, or 0 when no response came back.
     * @param string $errorCode Stable code of the error, such as `invalid_token` or `validation_failed`.
     * @param mixed $body The response body as received: decoded JSON, or text.
     * @param array<string, list<string>> $headers
     */
    public function __construct(
        private readonly int $status,
        private readonly string $errorCode,
        string $message,
        private readonly mixed $body = null,
        private readonly array $headers = [],
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    /** The HTTP status, or 0 when no response came back. */
    public function getStatus(): int
    {
        return $this->status;
    }

    /** Stable code of the error, such as `invalid_token`, `forbidden` or `validation_failed`. */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /** The response body as received, for what the exception does not carry. */
    public function getBody(): mixed
    {
        return $this->body;
    }

    /**
     * The response headers, by name as received.
     *
     * @return array<string, list<string>>
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }
}
