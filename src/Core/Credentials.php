<?php

declare(strict_types=1);

namespace Kreezalid\Core;

/**
 * What a sign-in gives: the access token, and the token that renews it.
 *
 * @internal
 */
final class Credentials
{
    /**
     * @param ?string $refreshToken Null where the marketplace gives a 30-day access token alone.
     * @param ?int $expiresAt When the access token expires, in seconds since the epoch; null when unknown.
     */
    public function __construct(
        public readonly string $token,
        public readonly ?string $refreshToken,
        public readonly ?int $expiresAt,
    ) {
    }

    /**
     * The pair in the body of `POST /auth/login` or `POST /auth/refresh`, or as kept in a store.
     */
    public static function fromBody(mixed $body): ?self
    {
        if (!is_array($body)) {
            return null;
        }
        $token = $body['token'] ?? null;
        if (!is_string($token) || $token === '') {
            return null;
        }
        $refresh = $body['refresh_token'] ?? null;
        $expiresAt = $body['expires_at'] ?? null;
        $expiresIn = $body['expires_in'] ?? null;

        return new self(
            $token,
            is_string($refresh) && $refresh !== '' ? $refresh : null,
            is_int($expiresAt) ? $expiresAt : (is_int($expiresIn) ? time() + $expiresIn : null),
        );
    }

    /**
     * What a store holds: the pair as JSON. A value that is not JSON is an access token
     * alone, as a store filled before renewal, or by the application itself, holds it.
     */
    public static function parse(?string $value): ?self
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (str_starts_with($value, '{')) {
            try {
                return self::fromBody(json_decode($value, true, 512, JSON_THROW_ON_ERROR));
            } catch (\JsonException) {
                return null;
            }
        }

        return new self($value, null, null);
    }

    public function serialize(): string
    {
        if ($this->refreshToken === null) {
            return $this->token;
        }
        $pair = ['token' => $this->token, 'refresh_token' => $this->refreshToken];
        if ($this->expiresAt !== null) {
            $pair['expires_at'] = $this->expiresAt;
        }

        return json_encode($pair, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
