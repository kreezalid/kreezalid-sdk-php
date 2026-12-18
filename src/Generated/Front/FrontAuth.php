<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The auth operations of the Front API.
 *
 * @phpstan-import-type AuthTokens from Models
 * @phpstan-import-type User from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontAuth
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Sign in
     *
     * Checks a member's email address and password and returns an access token and a refresh token. Send the access token as `Authorization: Bearer <token>` on the following requests: it is valid for one hour (`expires_in`, in seconds). Before it expires, or when a request answers `401` (`invalid_token`), get a new pair from `POST /auth/refresh` with the refresh token. Signing out and changing the password revoke both. Only active, non-blocked accounts can sign in; any other account is answered like an unknown email address. This endpoint only works for a visitor who is not signed in: a request that already carries a valid token or session is refused with `403` (`signed_in`).
     *
     * @param array{
     *     email: string,
     *     password: string,
     * } $body
     * @param RequestOptions $options
     * @return AuthTokens
     */
    public function login(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('login', 'POST', '/auth/login', 'none', body: $body), $options);
        /** @var AuthTokens $result */
        $result = $response;

        return $result;
    }

    /**
     * Sign out
     *
     * Ends the member's server-side session and revokes every access token and every refresh token of the member issued until now, on all their devices. Delete the tokens from your app as well.
     *
     * @param RequestOptions $options
     */
    public function logout(array $options = []): void
    {
        $this->caller->call(new Call('logout', 'DELETE', '/auth/logout', 'required'), $options);
    }

    /**
     * Get the signed-in member
     *
     * Returns the profile of the member the access token (or the session) belongs to.
     *
     * @param RequestOptions $options
     * @return array{
     *     user?: User,
     *     can_create_listing?: bool,
     * }
     */
    public function me(array $options = []): array
    {
        $response = $this->caller->call(new Call('getMe', 'GET', '/auth/me', 'required'), $options);
        /**
         * @var array{
         *     user?: User,
         *     can_create_listing?: bool,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Refresh the access token
     *
     * Exchanges a refresh token for a new access token and a new refresh token, so the member stays signed in without typing their password again. A refresh token serves once: keep the new one. A refresh token presented again more than 30 seconds after it served ends the sign-in it belongs to, on every copy of it, and the member signs in again. Within those 30 seconds it is answered with another pair of the same sign-in: the requests a server-rendered front sends at the same time can all renew the token. It is valid for 30 days from the moment it is issued; signing out and changing the password revoke it. The access token that just expired may be sent along or not: it is ignored.
     *
     * @param array{
     *     refresh_token: string,
     * } $body
     * @param RequestOptions $options
     * @return AuthTokens
     */
    public function refresh(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('refreshToken', 'POST', '/auth/refresh', 'none', body: $body), $options);
        /** @var AuthTokens $result */
        $result = $response;

        return $result;
    }
}
