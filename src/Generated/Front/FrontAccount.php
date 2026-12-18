<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The account operations of the Front API.
 *
 * @phpstan-import-type User from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontAccount
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Activate an account
     *
     * Activates a member account with the token of the confirmation link emailed by `POST /account/create`, on a marketplace that requires email confirmation. A token works once and is valid for 7 days. The member is not signed in: sign in afterwards with `POST /auth/login`. A welcome email is sent, as on the marketplace's own page.
     *
     * @param array{
     *     token: string,
     * } $body
     * @param RequestOptions $options
     */
    public function activate(array $body, array $options = []): void
    {
        $this->caller->call(new Call('activateAccount', 'POST', '/account/activate', 'none', body: $body), $options);
    }

    /**
     * Change the signed-in member's password
     *
     * Replaces the signed-in member's password with the one you send, once `current_password` matches the password in force. The access tokens issued before are revoked, and the member is signed out of the storefront.
     *
     * @param array{
     *     current_password: string,
     *     password: string,
     * } $body
     * @param RequestOptions $options
     */
    public function changePassword(array $body, array $options = []): void
    {
        $this->caller->call(new Call('changePassword', 'POST', '/account/change-password', 'required', body: $body), $options);
    }

    /**
     * Create a member account
     *
     * Registers a new member with an email address and a password, then sends a welcome email. When the marketplace requires email confirmation, the account stays inactive (and cannot sign in) until the member opens the confirmation link sent by email. When the request carries a storefront key whose site address the marketplace set (Settings › API › Front API), that link leads to `<site>/activate-account?token=…` on your site, which sends the token to `POST /account/activate`; otherwise to the marketplace's own page. Accounts registered with an email domain the marketplace refuses are created blocked. Send `group_id` to choose the member group; without `account_type`, it is derived from the group (`individual` by default). Only the fields below are written: any other field is ignored. Sign in afterwards with `POST /auth/login`: this endpoint does not return a token. It only works for a visitor who is not signed in: a request that already carries a valid token or session is refused with `403` (`signed_in`).
     *
     * @param array{
     *     email: string,
     *     password: string,
     *     first_name?: string,
     *     last_name?: string,
     *     display_name?: string,
     *     username?: string,
     *     business_name?: string,
     *     account_type?: 'individual'|'company'|'soletrader'|'non_profit',
     *     group_id?: int,
     *     external_id?: string,
     *     lang?: string,
     *     currency?: string,
     *     timezone?: string,
     *     birthday?: string,
     *     nationality?: string,
     *     description?: string,
     *     phone_country_code?: string,
     *     phone_number?: string,
     *     address_line1?: string,
     *     address_line2?: string,
     *     address_city?: string,
     *     address_zipcode?: string,
     *     address_state?: string,
     *     address_country?: string,
     *     company_number?: string,
     *     company_website_url?: string,
     *     company_address_line1?: string,
     *     company_address_line2?: string,
     *     company_postal_code?: string,
     *     company_city?: string,
     *     company_state?: string,
     *     company_country?: string,
     *     ssn_last_4?: string,
     *     meta_title?: string,
     *     meta_description?: string,
     *     meta_keywords?: string,
     *     attributes?: array<string, mixed>,
     * } $body
     * @param array{
     *     'no-confirmation-email'?: string,
     * } $query
     * @param RequestOptions $options
     * @return User
     */
    public function create(array $body, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('createAccount', 'POST', '/account/create', 'none', query: $query, body: $body), $options);
        /** @var User $result */
        $result = Operation::field($response, 'user');

        return $result;
    }

    /**
     * Check whether an email address is registered
     *
     * Tells whether an account already uses this email address, for instance before showing a sign-in or a sign-up form. It only works for a visitor who is not signed in: a request that already carries a valid token or session is refused with `403` (`signed_in`).
     *
     * @param array{
     *     email: string,
     * } $body
     * @param RequestOptions $options
     */
    public function emailExists(array $body, array $options = []): bool
    {
        $response = $this->caller->call(new Call('checkEmailExists', 'POST', '/account/email-exist', 'none', body: $body), $options);
        /** @var bool $result */
        $result = Operation::field($response, 'exists');

        return $result;
    }

    /**
     * Request a password reset
     *
     * Emails the member a link to choose a new password. The link carries a single-use token, valid for one hour, to send to `POST /account/reset-password`. When the request carries a storefront key whose site address the marketplace set (Settings › API › Front API), the link leads to `<site>/reset-password?token=…&email=…` on your site; otherwise to the marketplace's own page. It only works for a visitor who is not signed in: a request that already carries a valid token or session is refused with `403` (`signed_in`).
     *
     * @param array{
     *     email: string,
     * } $body
     * @param RequestOptions $options
     */
    public function requestPasswordReset(array $body, array $options = []): void
    {
        $this->caller->call(new Call('requestPasswordReset', 'POST', '/account/forgot-password', 'none', body: $body), $options);
    }

    /**
     * Reset a forgotten password
     *
     * Sets a new password with the token from the reset link emailed by `POST /account/forgot-password`. A token works once. It only works for a visitor who is not signed in: a request that already carries a valid token or session is refused with `403` (`signed_in`).
     *
     * @param array{
     *     email: string,
     *     password: string,
     *     token: string,
     * } $body
     * @param RequestOptions $options
     */
    public function resetPassword(array $body, array $options = []): void
    {
        $this->caller->call(new Call('resetPassword', 'POST', '/account/reset-password', 'none', body: $body), $options);
    }

    /**
     * Update the signed-in member's profile
     *
     * Updates the fields you send on the signed-in member's profile; the others are left unchanged. Only the fields listed below are accepted: any other field (including `password`, see `POST /account/change-password`) rejects the whole request with `400`. The response is the profile as saved.
     *
     * @param array{
     *     email?: string,
     *     current_password?: string,
     *     image?: string,
     *     first_name?: string,
     *     last_name?: string,
     *     display_name?: string,
     *     username?: string,
     *     business_name?: string,
     *     account_type?: 'individual'|'company'|'soletrader'|'non_profit',
     *     group_id?: int,
     *     external_id?: string,
     *     lang?: string,
     *     currency?: string,
     *     timezone?: string,
     *     birthday?: string,
     *     nationality?: string,
     *     description?: string,
     *     phone_country_code?: string,
     *     phone_number?: string,
     *     address_line1?: string,
     *     address_line2?: string,
     *     address_city?: string,
     *     address_zipcode?: string,
     *     address_state?: string,
     *     address_country?: string,
     *     company_number?: string,
     *     company_website_url?: string,
     *     company_address_line1?: string,
     *     company_address_line2?: string,
     *     company_postal_code?: string,
     *     company_city?: string,
     *     company_state?: string,
     *     company_country?: string,
     *     ssn_last_4?: string,
     *     meta_title?: string,
     *     meta_description?: string,
     *     meta_keywords?: string,
     *     attributes?: array<string, mixed>,
     * } $body
     * @param RequestOptions $options
     * @return User
     */
    public function update(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateAccount', 'PATCH', '/account/update', 'required', body: $body), $options);
        /** @var User $result */
        $result = Operation::field($response, 'user');

        return $result;
    }
}
