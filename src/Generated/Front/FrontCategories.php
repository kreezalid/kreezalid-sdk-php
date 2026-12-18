<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The categories operations of the Front API.
 *
 * @phpstan-import-type Category from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontCategories
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Get a category
     *
     * Returns one category with its descriptions and its whole tree of sub-categories. Works without an access token.
     *
     * @param array{
     *     locale?: string,
     * } $query
     * @param RequestOptions $options
     * @return Category
     */
    public function get(int $categoryId, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('getCategory', 'GET', '/categories/' . Operation::segment($categoryId), 'optional', query: $query), $options);
        /** @var Category $result */
        $result = Operation::field($response, 'category');

        return $result;
    }

    /**
     * List categories
     *
     * Returns the listing categories as a tree: top-level categories, each with its sub-categories nested in `children`. Filters apply to every category; a category whose parent is filtered out is returned at the top level. The list is not paginated. Works without an access token.
     *
     * @param array{
     *     locale?: string,
     *     parent_id?: int,
     *     is_featured?: bool,
     *     child_count?: int,
     *     product_count?: int,
     *     limit?: int,
     *     fields?: string,
     * } $query
     * @param RequestOptions $options
     * @return list<Category>
     */
    public function list(array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('listCategories', 'GET', '/categories', 'optional', query: $query), $options);
        /** @var list<Category> $result */
        $result = Operation::field($response, 'categories');

        return $result;
    }
}
