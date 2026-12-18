<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The catalog operations of the Front API.
 *
 * @phpstan-import-type CatalogFacets from Models
 * @phpstan-import-type CatalogListing from Models
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontCatalog
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Get a listing of the catalogue
     *
     * Returns a listing the marketplace shows to everyone, with its images, attributes, variants, vendor and order type: what its page on the storefront shows. A listing that is not in the catalogue (a draft, one waiting for approval or refused, one of a vendor who is disabled, banned or hidden, one kept off the catalogue) is answered 404, as one that does not exist. Works without an access token; a token changes nothing.
     *
     * @param array{
     *     locale?: string,
     * } $query
     * @param RequestOptions $options
     * @return CatalogListing
     */
    public function get(int $listingId, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('getCatalogListing', 'GET', '/catalog/listings/' . Operation::segment($listingId), 'optional', query: $query), $options);
        /** @var CatalogListing $result */
        $result = Operation::field($response, 'listing');

        return $result;
    }

    /**
     * Search the catalogue
     *
     * Returns the listings the marketplace shows to everyone, a page at a time, searched as on its storefront: the same criteria give the same listings, in the same order, with the same total as its search and category pages. The facets say what the listings found offer to filter on. Works without an access token; a token changes nothing.
     *
     * @param array{
     *     q?: string,
     *     category_id?: int,
     *     seller_id?: int,
     *     price_min?: int|float,
     *     price_max?: int|float,
     *     attributes?: array<string, mixed>,
     *     order_type?: string,
     *     sort?: string,
     *     locale?: string,
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return array{
     *     listings: list<CatalogListing>,
     *     pagination: Pagination,
     *     facets: CatalogFacets,
     *     sort_options: list<array{
     *         handle?: string,
     *         title?: string,
     *         selected?: bool,
     *     }>,
     * }
     */
    public function search(array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('searchCatalog', 'GET', '/catalog/listings', 'optional', query: $query), $options);
        /**
         * @var array{
         *     listings: list<CatalogListing>,
         *     pagination: Pagination,
         *     facets: CatalogFacets,
         *     sort_options: list<array{
         *         handle?: string,
         *         title?: string,
         *         selected?: bool,
         *     }>,
         * } $result
         */
        $result = $response;

        return $result;
    }
}
