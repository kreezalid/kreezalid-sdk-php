<?php

declare(strict_types=1);

namespace Kreezalid;

/**
 * Lives as long as the client: scripts, tests, workers that sign in once.
 */
final class MemoryTokenStore implements TokenStore
{
    public function __construct(private ?string $value = null)
    {
    }

    public function get(): ?string
    {
        return $this->value;
    }

    public function set(string $value): void
    {
        $this->value = $value;
    }

    public function clear(): void
    {
        $this->value = null;
    }
}
