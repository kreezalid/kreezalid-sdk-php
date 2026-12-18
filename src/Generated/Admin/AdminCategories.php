<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The categories operations of the Admin API.
 *
 * @phpstan-import-type Category from Models
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminCategories
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Create a category
     *
     * Creates a listing category. `title` is required. The response always has the HTTP status 200: read `success` to know whether the category was created. On failure, `message` is either a sentence or an object listing the invalid fields.
     *
     * @param array{
     *     title: string,
     *     parent_id?: int|null,
     *     description?: string,
     *     slug?: string,
     *     external_id?: string,
     * } $body
     * @param RequestOptions $options
     * @return array{
     *     id?: int|null,
     *     success?: bool,
     *     message?: mixed,
     * }
     */
    public function create(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('addListingCategory', 'POST', '/categories/add', 'required', body: $body), $options);
        /**
         * @var array{
         *     id?: int|null,
         *     success?: bool,
         *     message?: mixed,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * List categories
     *
     * Same endpoint as Search categories, under the collection path: returns a paginated list of your listing categories, newest first. Any query parameter other than `page` and `limit` is an exact-match filter on the category field of the same name.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return Page<Category, Pagination>
     */
    public function list(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('listCategories', 'GET', '/categories', 'required', query: $query), $options);
        /** @var Page<Category, Pagination> $result */
        $result = Operation::page($response, 'categories');

        return $result;
    }

    /**
     * Every item of categories->list(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, Category, mixed, void>
     */
    public function iterate(array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, Category, mixed, void> $result */
        $result = Operation::iterate(fn (int $page) => $this->list([...$query, 'page' => $page], $options));

        return $result;
    }

    /**
     * Search categories
     *
     * Returns a paginated list of your listing categories, newest first, filtered by the query parameters you send. Every query parameter other than `page` and `limit` is an exact-match filter on the category field of the same name, for example `?parent_id=4242` or `?title=Shoes`; a name that is not a category field (including `sort` or `fields`) makes the request fail. Each result carries `id`, `title`, `slug`, `url`, `image` and `order_types`; the counters, `image_alt` and `parent_id` are returned as null and `children` as an empty list.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     *     parent_id?: int,
     * } $query
     * @param RequestOptions $options
     * @return Page<Category, Pagination>
     */
    public function search(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('searchCategories', 'GET', '/categories/search', 'required', query: $query), $options);
        /** @var Page<Category, Pagination> $result */
        $result = Operation::page($response, 'categories');

        return $result;
    }

    /**
     * Every item of categories->search(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     limit?: int,
     *     parent_id?: int,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, Category, mixed, void>
     */
    public function iterateSearch(array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, Category, mixed, void> $result */
        $result = Operation::iterate(fn (int $page) => $this->search([...$query, 'page' => $page], $options));

        return $result;
    }
}
