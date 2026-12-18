<?php

declare(strict_types=1);

namespace Kreezalid\Core;

/**
 * @internal
 */
final class Response
{
    /**
     * @param array<string, list<string>> $headers
     * @param mixed $body Decoded JSON, the text of another body, or null when there is none.
     */
    public function __construct(
        public readonly int $status,
        public readonly array $headers,
        public readonly mixed $body,
    ) {
    }
}
