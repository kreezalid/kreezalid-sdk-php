<?php

declare(strict_types=1);

namespace Kreezalid;

// Where the Front API session of a member is kept between requests: a PHP session, a
// cookie, a cache entry.
//
// A store holds one opaque string: the access token and the refresh token that renews it,
// written by the client. A store keeps it as it is and never reads it. The string is the
// one the TypeScript and Python SDKs write, so a front in either can share it.

interface TokenStore
{
    public function get(): ?string;

    public function set(string $value): void;

    public function clear(): void;
}
