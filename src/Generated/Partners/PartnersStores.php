<?php

// Generated from partners-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Partners;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The stores operations of the Partners API.
 *
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type Store from Models
 * @phpstan-import-type StoreInput from Models
 * @phpstan-import-type StoreWriteResult from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class PartnersStores
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Create a store, or update the one already carrying this code
     *
     * Posting a store whose `external_id` already exists UPDATES it. This is what lets you replay your whole store list on a schedule without creating duplicates. `POST /stores/add` is an alias of this endpoint. Only the documented store fields are saved; `opening_hours` and `pickup_hours` each replace that schedule when sent (an empty list clears it) and are left alone when omitted. The store and its hours are saved together or not at all. The response has HTTP status 200 whether the store was saved or refused: check `success`.
     *
     * @param StoreInput $body
     * @param RequestOptions $options
     * @return StoreWriteResult
     */
    public function create(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('addStore', 'POST', '/stores', 'required', body: $body), $options);
        /** @var StoreWriteResult $result */
        $result = $response;

        return $result;
    }

    /**
     * Delete a store
     *
     * Refused while the store still holds listings: move them to another store, or unpublish them, first. The response has HTTP status 200 whether the store was deleted or not: check `success`.
     *
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function delete(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('deleteStore', 'DELETE', '/stores/' . Operation::segment($id), 'required'), $options);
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
     * Retrieve one store
     *
     * Returns one store of the vendor the credential belongs to, wrapped in a `store` key.
     *
     * @param RequestOptions $options
     * @return Store
     */
    public function get(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getStore', 'GET', '/stores/' . Operation::segment($id), 'required'), $options);
        /** @var Store $result */
        $result = Operation::field($response, 'store');

        return $result;
    }

    /**
     * List your vendor's stores
     *
     * Lists the stores of the vendor the credential belongs to, the default store first, then by name. 50 stores per page by default.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return Page<Store, Pagination>
     */
    public function list(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('getStores', 'GET', '/stores', 'required', query: $query), $options);
        /** @var Page<Store, Pagination> $result */
        $result = Operation::page($response, 'stores');

        return $result;
    }

    /**
     * Every item of stores->list(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, Store, mixed, void>
     */
    public function iterate(array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, Store, mixed, void> $result */
        $result = Operation::iterate(fn (int $page) => $this->list([...$query, 'page' => $page], $options));

        return $result;
    }

    /**
     * Update a store by its Kreezalid id
     *
     * Update a store by its `id`, as returned by GET /stores — this is how a store with no `external_id` is completed, including by giving it one. A store that has an `external_id` can also be updated by POSTing it to /stores. `PUT /stores/{id}` behaves the same. Send only the fields you change. The response has HTTP status 200 whether the store was saved or refused: check `success`.
     *
     * @param StoreInput $body
     * @param RequestOptions $options
     * @return StoreWriteResult
     */
    public function update(int $id, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('editStore', 'PATCH', '/stores/' . Operation::segment($id), 'required', body: $body), $options);
        /** @var StoreWriteResult $result */
        $result = $response;

        return $result;
    }
}
