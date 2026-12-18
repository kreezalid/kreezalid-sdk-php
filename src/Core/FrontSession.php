<?php

declare(strict_types=1);

namespace Kreezalid\Core;

use Kreezalid\Exception\AuthenticationException;
use Kreezalid\TokenStore;

/**
 * The Front API session of one member.
 *
 * The access token goes with each call that accepts it; the pair is kept after
 * `auth->login()` (and after an `auth->refresh()` the application makes itself) and
 * dropped after `auth->logout()`. A refused access token is renewed once with
 * `POST /auth/refresh`, and the call sent again; when the renewal is refused too, the
 * session ends.
 *
 * @internal
 *
 * @phpstan-import-type RequestOptions from Operation
 */
final class FrontSession implements Caller
{
    /** The token whose refusal ended the session, so that it ends once. */
    private ?string $expired = null;

    /**
     * @param (\Closure(AuthenticationException): void)|null $onSessionExpired
     */
    public function __construct(
        public readonly Transport $transport,
        private readonly TokenStore $store,
        private readonly ?\Closure $onSessionExpired = null,
    ) {
    }

    public function call(Call $call, array $options = []): mixed
    {
        $held = $call->auth === 'none' ? null : Credentials::parse($this->store->get());
        try {
            $body = $this->send($call, $held?->token, $options);
        } catch (AuthenticationException $exception) {
            if ($exception->getErrorCode() !== 'invalid_token' || $held === null) {
                throw $exception;
            }
            if ($call->operation === 'logout') {
                // The session was already over: signing out has nothing left to do.
                $this->store->clear();

                return null;
            }
            $renewed = $this->renewOnce($held);
            if ($renewed === null) {
                $this->expire($held->token, $exception);
                throw $exception;
            }
            try {
                $body = $this->send($call, $renewed->token, $options);
            } catch (AuthenticationException $retryException) {
                if ($retryException->getErrorCode() === 'invalid_token') {
                    $this->expire($renewed->token, $retryException);
                }
                throw $retryException;
            }
        }
        $this->after($call, $body);

        return $body;
    }

    public function expiresAt(): ?int
    {
        return Credentials::parse($this->store->get())?->expiresAt;
    }

    /**
     * Renews the pair now. True when renewed; false when there is nothing to renew, or when
     * the API refused the refresh token, which ends the session. A network failure is
     * thrown and leaves the session as it was.
     */
    public function renew(): bool
    {
        $held = Credentials::parse($this->store->get());
        if ($held === null || $held->refreshToken === null) {
            return false;
        }
        if ($this->renewOnce($held) === null) {
            $this->expire($held->token, new AuthenticationException(401, 'invalid_token', 'The refresh token was refused: sign in again.'));

            return false;
        }

        return true;
    }

    /**
     * @param RequestOptions $options
     */
    private function send(Call $call, ?string $token, array $options): mixed
    {
        $headers = $token === null ? [] : ['Authorization' => "Bearer {$token}"];

        return $this->transport->send($call->method, $call->path, $call->query, $call->body, $headers, $options)->body;
    }

    private function after(Call $call, mixed $body): void
    {
        if ($call->operation === 'login' || $call->operation === 'refreshToken') {
            $credentials = Credentials::fromBody($body);
            if ($credentials !== null) {
                $this->store->set($credentials->serialize());
            }
        } elseif ($call->operation === 'logout') {
            $this->store->clear();
        }
    }

    private function renewOnce(Credentials $refused): ?Credentials
    {
        // Another request, sharing the store, may have renewed it meanwhile.
        $current = Credentials::parse($this->store->get());
        if ($current !== null && $current->token !== $refused->token) {
            return $current;
        }
        if ($refused->refreshToken === null) {
            return null;
        }
        try {
            $response = $this->transport->send('POST', '/auth/refresh', [], ['refresh_token' => $refused->refreshToken]);
        } catch (AuthenticationException) {
            // A refused refresh token ends the session; a network failure does not.
            return null;
        }
        $renewed = Credentials::fromBody($response->body);
        if ($renewed !== null) {
            $this->store->set($renewed->serialize());
        }

        return $renewed;
    }

    private function expire(string $refused, AuthenticationException $exception): void
    {
        if ($this->expired === $refused) {
            return;
        }
        $this->expired = $refused;
        $current = Credentials::parse($this->store->get());
        // A sign-in that happened meanwhile started a new session: leave it alone.
        if ($current !== null && $current->token !== $refused) {
            return;
        }
        $this->store->clear();
        if ($this->onSessionExpired !== null) {
            ($this->onSessionExpired)($exception);
        }
    }
}
