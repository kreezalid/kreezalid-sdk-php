<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The users operations of the Admin API.
 *
 * @phpstan-import-type Metafield from Models
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type User from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminUsers
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Add user's metafields
     *
     * Adds one metafield, or several when you send an array of them. A metafield with the same `namespace` and `title` as an existing one of this user replaces its value. The metafield may also be wrapped in a `metafield` key.
     *
     * @param Metafield|list<Metafield> $body
     * @param RequestOptions $options
     * @return array{
     *     metafield?: list<Metafield>,
     *     metafields?: list<Metafield>,
     * }
     */
    public function addMetafields(int $id, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('Add user\'s metafields', 'POST', '/users/' . Operation::segment($id) . '/metafields', 'required', body: $body), $options);
        /**
         * @var array{
         *     metafield?: list<Metafield>,
         *     metafields?: list<Metafield>,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Add user
     *
     * Creates a user in an existing group. The answer always has the HTTP status 200: check `success`. When the user cannot be created, `message` says why: a sentence, or an object listing the invalid fields.
     *
     * @param array{
     *     email: string,
     *     group_id: int,
     *     password?: string,
     *     avatar?: string,
     *     external_id?: string,
     *     account_type?: 'individual'|'company'|'non_profit'|'soletrader',
     *     first_name?: string,
     *     last_name?: string,
     *     username?: string,
     *     business_name?: string,
     *     address_line1?: string,
     *     address_line2?: string,
     *     address_city?: string,
     *     address_zipcode?: string,
     *     address_state?: string,
     *     address_country?: string,
     *     nationality?: string,
     *     phone_country_code?: string,
     *     phone_number?: string,
     *     lang?: string,
     *     timezone?: string,
     * } $body
     * @param RequestOptions $options
     * @return array{
     *     id?: int|null,
     *     success?: bool,
     *     message?: string|array<string, mixed>,
     *     content?: list<mixed>,
     * }
     */
    public function create(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('addUser', 'POST', '/users/add', 'required', body: $body), $options);
        /**
         * @var array{
         *     id?: int|null,
         *     success?: bool,
         *     message?: string|array<string, mixed>,
         *     content?: list<mixed>,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Delete user
     *
     * Deletes a user. Check `success` in the response.
     *
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function delete(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('deleteUser', 'DELETE', '/users/' . Operation::segment($id), 'required'), $options);
        /**
         * @var array{
         *     success?: bool,
         *     message?: string,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Retrieve user
     *
     * Retrieves a user from its unique identifier.
     *
     * @param array{
     *     fields?: string,
     * } $query
     * @param RequestOptions $options
     * @return User
     */
    public function get(int $id, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('getUser', 'GET', '/users/' . Operation::segment($id), 'required', query: $query), $options);
        /** @var User $result */
        $result = Operation::field($response, 'user');

        return $result;
    }

    /**
     * Get user payment account
     *
     * Returns the most recent account of the user at your active payment gateway, or null when the user has none.
     *
     * @param RequestOptions $options
     * @return array{
     *     psp?: string,
     *     config_ig?: int,
     *     account_id?: string,
     *     created?: string,
     * }|null
     */
    public function getPaymentAccount(int $id, array $options = []): ?array
    {
        $response = $this->caller->call(new Call('getUserPaymentAccount', 'GET', '/users/' . Operation::segment($id) . '/psp_account', 'required'), $options);
        /**
         * @var array{
         *     psp?: string,
         *     config_ig?: int,
         *     account_id?: string,
         *     created?: string,
         * }|null $result
         */
        $result = Operation::field($response, 'psp_account');

        return $result;
    }

    /**
     * List all users
     *
     * Returns your users, most recent first, 25 per page by default.
     *
     * @param array{
     *     group_id?: string,
     *     page?: int,
     *     limit?: int,
     *     fields?: string,
     * } $query
     * @param RequestOptions $options
     * @return Page<User, Pagination>
     */
    public function list(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('getUsers', 'GET', '/users', 'required', query: $query), $options);
        /** @var Page<User, Pagination> $result */
        $result = Operation::page($response, 'users');

        return $result;
    }

    /**
     * Every item of users->list(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     group_id?: string,
     *     limit?: int,
     *     fields?: string,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, User, mixed, void>
     */
    public function iterate(array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, User, mixed, void> $result */
        $result = Operation::iterate(fn (int $page) => $this->list([...$query, 'page' => $page], $options));

        return $result;
    }

    /**
     * Get user's metafields
     *
     * Lists the metafields attached to a user.
     *
     * @param RequestOptions $options
     * @return list<Metafield>
     */
    public function listMetafields(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getUserMetafields', 'GET', '/users/' . Operation::segment($id) . '/metafields', 'required'), $options);
        /** @var list<Metafield> $result */
        $result = Operation::field($response, 'metafields');

        return $result;
    }

    /**
     * Update user
     *
     * Updates the fields you send and leaves the others unchanged. The response says whether the update was saved: check `success`.
     *
     * @param array{
     *     email?: string,
     *     group_id?: int,
     *     password?: string,
     *     avatar?: string,
     *     external_id?: string,
     *     account_type?: 'individual'|'company'|'non_profit'|'soletrader',
     *     first_name?: string,
     *     last_name?: string,
     *     username?: string,
     *     business_name?: string,
     *     address_line1?: string,
     *     address_line2?: string,
     *     address_city?: string,
     *     address_zipcode?: string,
     *     address_state?: string,
     *     address_country?: string,
     *     nationality?: string,
     *     phone_country_code?: string,
     *     phone_number?: string,
     *     lang?: string,
     *     timezone?: string,
     *     active?: bool,
     * } $body
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function update(int $id, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateUser', 'PUT', '/users/' . Operation::segment($id) . '/update', 'required', body: $body), $options);
        /**
         * @var array{
         *     success?: bool,
         *     message?: string,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Set a vendor's store cover
     *
     * Downloads the image at `url` and makes it the cover image of the user's store, creating the store if the user has none. Available when the advanced store feature is enabled on your marketplace. Check `success` in the response.
     *
     * @param array{
     *     url: string,
     * } $body
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function uploadStoreCover(int $id, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('uploadUserStoreCover', 'POST', '/users/' . Operation::segment($id) . '/store_cover', 'required', body: $body), $options);
        /**
         * @var array{
         *     success?: bool,
         *     message?: string,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Add an image to a vendor's store gallery
     *
     * Downloads the image at `url` and adds it to the gallery of the user's store, creating the store if the user has none. Available when the store gallery is enabled on your marketplace. Check `success` in the response.
     *
     * @param array{
     *     url: string,
     *     position?: int,
     * } $body
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function uploadStoreMedia(int $id, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('uploadUserStoreMedia', 'POST', '/users/' . Operation::segment($id) . '/store_media', 'required', body: $body), $options);
        /**
         * @var array{
         *     success?: bool,
         *     message?: string,
         * } $result
         */
        $result = $response;

        return $result;
    }
}
