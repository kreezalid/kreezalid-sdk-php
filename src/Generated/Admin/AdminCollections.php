<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The collections operations of the Admin API.
 *
 * @phpstan-import-type Collection from Models
 * @phpstan-import-type CollectionInput from Models
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminCollections
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Create or update collection
     *
     * Creates a top-level collection. To create a sub-collection, use `POST /collections/{parent_handle}`. If a collection with this handle already exists under the same parent, its title and metadata are updated instead (metadata only when sent; a storefront collection keeps a name, as with PATCH) and 200 is returned. A handle already used under another parent is refused with 400. A handle that is not lowercase letters, digits and dashes is kept as your own code and a URL-safe handle is derived from it; later calls may use either.
     *
     * @param array{
     *     handle: string,
     *     title?: string,
     *     metadata?: array<string, mixed>,
     * } $body
     * @param RequestOptions $options
     * @return Collection
     */
    public function create(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('createCollection', 'POST', '/collections', 'required', body: $body), $options);
        /** @var Collection $result */
        $result = $response;

        return $result;
    }

    /**
     * Create or update a sub-collection
     *
     * Creates a sub-collection under an existing collection. If a collection with this handle already exists under the same parent, its title and metadata are updated instead (metadata only when sent; a storefront collection keeps a name, as with PATCH) and 200 is returned. A handle already used under another parent is refused with 400. A handle that is not lowercase letters, digits and dashes is kept as your own code and a URL-safe handle is derived from it; later calls may use either.
     *
     * @param array{
     *     handle: string,
     *     title?: string,
     *     metadata?: array<string, mixed>,
     * } $body
     * @param RequestOptions $options
     * @return Collection
     */
    public function createChild(string $parentHandle, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('createSubCollection', 'POST', '/collections/' . Operation::segment($parentHandle), 'required', body: $body), $options);
        /** @var Collection $result */
        $result = $response;

        return $result;
    }

    /**
     * Delete collection
     *
     * Delete a collection by its handle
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
        $response = $this->caller->call(new Call('deleteCollection', 'DELETE', '/collections/' . Operation::segment($handle), 'required', query: $query), $options);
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
     * Detach a collection from its model
     *
     * Takes a collection made by a collection model out of it, for good: its value leaves the model's list of values, so that applying the model again does not make a new collection for it. It keeps the conditions it has and, written into it, every field it took from the model: it shows exactly as before, and from then on its fields and conditions are its own. The model's last value cannot leave it: delete the model instead, and its collections stay online, detached.
     *
     * @param array{
     *     by?: 'handle'|'id',
     * } $query
     * @param RequestOptions $options
     * @return Collection
     */
    public function detach(string $handle, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('detachCollection', 'POST', '/collections/' . Operation::segment($handle) . '/detach', 'required', query: $query), $options);
        /** @var Collection $result */
        $result = $response;

        return $result;
    }

    /**
     * Get all collections
     *
     * Returns your top-level collections, the most recent first, 25 per page by default. Their sub-collections are listed with `GET /collections/{parent_handle}`.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return Page<Collection, Pagination>
     */
    public function list(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('getAllCollections', 'GET', '/collections', 'required', query: $query), $options);
        /** @var Page<Collection, Pagination> $result */
        $result = Operation::page($response, 'collections');

        return $result;
    }

    /**
     * Every item of collections->list(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, Collection, mixed, void>
     */
    public function iterate(array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, Collection, mixed, void> $result */
        $result = Operation::iterate(fn (int $page) => $this->list([...$query, 'page' => $page], $options));

        return $result;
    }

    /**
     * List the sub-collections of a collection
     *
     * Returns the sub-collections of a collection, the most recent first, 25 per page by default.
     *
     * @param array{
     *     by?: 'handle'|'id',
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return Page<Collection, Pagination>
     */
    public function listChildren(string $parentHandle, array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('listSubCollections', 'GET', '/collections/' . Operation::segment($parentHandle), 'required', query: $query), $options);
        /** @var Page<Collection, Pagination> $result */
        $result = Operation::page($response, 'collections');

        return $result;
    }

    /**
     * Every item of collections->listChildren(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     by?: 'handle'|'id',
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, Collection, mixed, void>
     */
    public function iterateChildren(string $parentHandle, array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, Collection, mixed, void> $result */
        $result = Operation::iterate(
            fn (int $page) => $this->listChildren(
                $parentHandle,
                [...$query, 'page' => $page],
                $options,
            ),
        );

        return $result;
    }

    /**
     * Get associated listings
     *
     * Get all listings associated with a specific collection or sub-collection
     *
     * @param array{
     *     by?: 'handle'|'id',
     * } $query
     * @param RequestOptions $options
     * @return list<array<string, mixed>>
     */
    public function listListings(string $handle, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('getListingsByCollection', 'GET', '/collections/' . Operation::segment($handle) . '/listings', 'required', query: $query), $options);
        /** @var list<array<string, mixed>> $result */
        $result = $response;

        return $result;
    }

    /**
     * Update collection
     *
     * Updates the fields sent, and only those. Besides the integrator's fields (title, metadata, handle), a collection's page can be written: the storefront switch, texts, SEO, indexing and conditions, checked as the back office checks them. A storefront collection always has a name: sent without one, it takes its page_title, and is refused with neither; a collection without a page may have none. A storefront collection never takes an address a page, a route or another collection holds, and one that changes address redirects from the old one. On a collection made by a model, the conditions and the type are its model's and are refused here; every other inherited field takes null for the model's pattern, an empty string for nothing on purpose, or its own value (never an empty name). The image is uploaded through the back office only.
     *
     * @param CollectionInput $body
     * @param array{
     *     by?: 'handle'|'id',
     * } $query
     * @param RequestOptions $options
     * @return Collection
     */
    public function update(string $handle, array $body, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('updateCollection', 'PATCH', '/collections/' . Operation::segment($handle), 'required', query: $query, body: $body), $options);
        /** @var Collection $result */
        $result = $response;

        return $result;
    }
}
