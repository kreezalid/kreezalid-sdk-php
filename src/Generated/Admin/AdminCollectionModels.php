<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The collectionModels operations of the Admin API.
 *
 * @phpstan-import-type CollectionModel from Models
 * @phpstan-import-type CollectionModelInput from Models
 * @phpstan-import-type CollectionModelResult from Models
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminCollectionModels
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Create a collection model
     *
     * Creates the model and one collection per value, at the address its handle_pattern gives. An address a page, a route or another collection holds is never taken: the collection gets the first free `-2`, `-3`…, and its change says what held it (`reason`, `wanted`). With dry_run=1, nothing is written: the answer is what would be done.
     *
     * @param CollectionModelInput $body
     * @param array{
     *     dry_run?: bool,
     * } $query
     * @param RequestOptions $options
     * @return CollectionModelResult
     */
    public function create(array $body, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('createCollectionModel', 'POST', '/collection-models', 'required', query: $query, body: $body), $options);
        /** @var CollectionModelResult $result */
        $result = $response;

        return $result;
    }

    /**
     * Delete a collection model
     *
     * Its collections stay where they are, online, on their own: each first takes what the model gave it (name, texts, SEO, indexing), so that it shows as before.
     *
     * @param array{
     *     by?: 'handle'|'id',
     * } $query
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function delete(string $handle, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('deleteCollectionModel', 'DELETE', '/collection-models/' . Operation::segment($handle), 'required', query: $query), $options);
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
     * Get a collection model and its collections
     *
     * The model, and its collections in its order (sort_by), as they show: each field a collection leaves unset filled from the model's pattern. `replaced` lists the fields a collection sets itself, an empty one included; `count` how many items it presents.
     *
     * @param array{
     *     by?: 'handle'|'id',
     * } $query
     * @param RequestOptions $options
     * @return CollectionModel
     */
    public function get(string $handle, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('getCollectionModel', 'GET', '/collection-models/' . Operation::segment($handle), 'required', query: $query), $options);
        /** @var CollectionModel $result */
        $result = $response;

        return $result;
    }

    /**
     * List collection models
     *
     * The models, 25 a page, each with its collections in short, in the model's order (sort_by).
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return Page<CollectionModel, Pagination>
     */
    public function list(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('getCollectionModels', 'GET', '/collection-models', 'required', query: $query), $options);
        /** @var Page<CollectionModel, Pagination> $result */
        $result = Operation::page($response, 'collection_models');

        return $result;
    }

    /**
     * Every item of collectionModels->list(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, CollectionModel, mixed, void>
     */
    public function iterate(array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, CollectionModel, mixed, void> $result */
        $result = Operation::iterate(fn (int $page) => $this->list([...$query, 'page' => $page], $options));

        return $result;
    }

    /**
     * Update a collection model
     *
     * Changes the fields sent, then brings its collections in step: conditions rewritten, new values' collections created, those of values taken out put offline, those of values put back online. `pivot` is the whole criterion: sent, it replaces the previous one, values in their new order. A model keeps its handle, and once it has collections, its type. With dry_run=1, nothing is written.
     *
     * @param CollectionModelInput $body
     * @param array{
     *     by?: 'handle'|'id',
     *     dry_run?: bool,
     * } $query
     * @param RequestOptions $options
     * @return CollectionModelResult
     */
    public function update(string $handle, array $body, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('updateCollectionModel', 'PATCH', '/collection-models/' . Operation::segment($handle), 'required', query: $query, body: $body), $options);
        /** @var CollectionModelResult $result */
        $result = $response;

        return $result;
    }
}
