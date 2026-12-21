<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The listings operations of the Admin API.
 *
 * @phpstan-import-type AttributeValueError from Models
 * @phpstan-import-type Listing from Models
 * @phpstan-import-type ListingInput from Models
 * @phpstan-import-type Metafield from Models
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminListings
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Add or update listing metafields
     *
     * Attaches one metafield, or an array of metafields, to a listing. A metafield with the same `namespace` and `title` as an existing one replaces its value. You can also wrap the body in a `metafield` key. When you send one metafield the response key is `metafield`; when you send an array it is `metafields`. Both hold an array.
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
        $response = $this->caller->call(new Call('addMetafieldsToListing', 'POST', '/listings/' . Operation::segment($id) . '/metafields', 'required', body: $body), $options);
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
     * Create several listings
     *
     * Creates several listings in one call. Send a JSON array of listings; each one follows the rules of Create listing. Required fields: `user_id` (the vendor), `title`, `description`, `price` (not zero) and the category (`category_id`, or `category` with an `id` or the `title` of an existing category). Unless you send them, `status` is published and `admin_status` approved, or draft and blocked when `is_online` is 0; `visibility` defaults to both. When you send `status`, the listing is still created as published. Nested fields can be sent with dotted keys, for example `attributes.color`. Each listing is created on its own: one failure does not stop the others. `responses` holds one result per listing, in the order you sent them. The HTTP status is 200 even when some listings failed; a listing refused for its attribute values carries them in `errors`, as Create listing answers them.
     *
     * @param list<ListingInput> $body
     * @param RequestOptions $options
     * @return list<array{
     *     id?: int|null,
     *     success?: bool,
     *     message?: string,
     *     errors?: list<AttributeValueError>,
     * }>
     */
    public function bulkCreate(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('bulkCreateListings', 'POST', '/listings/bulk', 'required', body: $body), $options);
        /**
         * @var list<array{
         *     id?: int|null,
         *     success?: bool,
         *     message?: string,
         *     errors?: list<AttributeValueError>,
         * }> $result
         */
        $result = Operation::field($response, 'responses');

        return $result;
    }

    /**
     * Create listing
     *
     * Creates a listing. Required fields: `user_id` (the vendor), `title`, `description`, `price` (not zero) and the category (`category_id`, or `category` with an `id` or the `title` of an existing category). Unless you send them, `status` is published and `admin_status` approved, or draft and blocked when `is_online` is 0; `visibility` defaults to both. When you send `status`, the listing is still created as published. Nested fields can be sent with dotted keys, for example `attributes.color`. `POST /listings/add` is accepted too. The response has the HTTP status 200 whether or not the listing was created: read `success`. The exception is an attribute value refused by its attribute: HTTP 422, nothing saved, the refused values in `errors`. An order type that the listing's category or its seller's group does not allow is refused the same way, with the allowed ones in `order_types`. When the marketplace has reached the number of listings its offer includes, the listing is refused with HTTP 403 and `error` `listings_cap_reached`, with the plan (`plan`), the cap (`limit`), the listings counted (`used`) and the help article (`help_url`). When it has reached the number of sellers its offer includes, a listing for a vendor who has none yet is refused the same way, with `error` `sellers_cap_reached` and the sellers counted.
     *
     * @param ListingInput $body
     * @param RequestOptions $options
     * @return array{
     *     id?: int|null,
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function create(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('addListing', 'POST', '/listings', 'required', body: $body), $options);
        /**
         * @var array{
         *     id?: int|null,
         *     success?: bool,
         *     message?: string,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Delete listing
     *
     * Deletes a listing and removes it from your marketplace search. The response has the HTTP status 200 whether or not the deletion succeeded: read `success`.
     *
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function delete(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('deleteListing', 'DELETE', '/listings/' . Operation::segment($id), 'required'), $options);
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
     * Retrieve listing
     *
     * Returns one listing, under the `product` key.
     *
     * @param RequestOptions $options
     * @return Listing
     */
    public function get(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getListing', 'GET', '/listings/' . Operation::segment($id), 'required'), $options);
        /** @var Listing $result */
        $result = Operation::field($response, 'product');

        return $result;
    }

    /**
     * Get listings
     *
     * Returns a paginated list of your listings, newest first. Listings of deleted, inactive or banned users are left out. Filter the results with the query parameters below, and reduce the payload with `fields`.
     *
     * Examples:
     * - `/listings?user_id=123&status=published`
     * - `/listings?user_id=123&admin_status[]=waiting&admin_status[]=rejected`
     * - `/listings?category_id=5,9&fields=id,title,price`
     *
     * Without `fields`, every field is returned. With `fields`, only the fields you list are returned (plus `category` when you ask for `attributes`).
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     *     admin_status?: string,
     *     category_id?: string,
     *     fields?: string,
     *     on_homepage?: int,
     *     order_type_id?: string,
     *     status?: string,
     *     user_id?: string,
     * } $query
     * @param RequestOptions $options
     * @return Page<Listing, Pagination>
     */
    public function list(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('getListings', 'GET', '/listings', 'required', query: $query), $options);
        /** @var Page<Listing, Pagination> $result */
        $result = Operation::page($response, 'listings');

        return $result;
    }

    /**
     * Every item of listings->list(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     limit?: int,
     *     admin_status?: string,
     *     category_id?: string,
     *     fields?: string,
     *     on_homepage?: int,
     *     order_type_id?: string,
     *     status?: string,
     *     user_id?: string,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, Listing, mixed, void>
     */
    public function iterate(array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, Listing, mixed, void> $result */
        $result = Operation::iterate(fn (int $page) => $this->list([...$query, 'page' => $page], $options));

        return $result;
    }

    /**
     * List listing attributes
     *
     * Returns every listing attribute of your marketplace with its options. Use an attribute `alias` as a key of the listing `attributes` field.
     *
     * @param RequestOptions $options
     * @return list<array{
     *     id?: int,
     *     alias?: string,
     *     title?: string,
     *     sanitized_title?: string|null,
     *     description?: string|null,
     *     input_type?: string,
     *     value_type?: string|null,
     *     required?: bool,
     *     unknown_option?: 'create'|'refuse',
     *     options?: list<array{
     *         id?: int,
     *         alias?: string|null,
     *         title?: string,
     *         attribute_id?: int,
     *     }>,
     * }>
     */
    public function listAttributes(array $options = []): array
    {
        $response = $this->caller->call(new Call('listListingAttributes', 'GET', '/listings/attributes', 'required'), $options);
        /**
         * @var list<array{
         *     id?: int,
         *     alias?: string,
         *     title?: string,
         *     sanitized_title?: string|null,
         *     description?: string|null,
         *     input_type?: string,
         *     value_type?: string|null,
         *     required?: bool,
         *     unknown_option?: 'create'|'refuse',
         *     options?: list<array{
         *         id?: int,
         *         alias?: string|null,
         *         title?: string,
         *         attribute_id?: int,
         *     }>,
         * }> $result
         */
        $result = Operation::field($response, 'attributes');

        return $result;
    }

    /**
     * List categories for listings
     *
     * Returns the listing categories of your marketplace as a flat list, to pick a `category_id` before you create a listing. The list is paginated with `page` and `limit`, without a pagination block in the response.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return list<array{
     *     id?: int,
     *     title?: string,
     *     page_title?: string|null,
     *     description?: string|null,
     *     slug?: string|null,
     *     listing_count?: int|null,
     *     url?: string|null,
     *     admin_url?: string|null,
     * }>
     */
    public function listCategories(array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('listListingCategories', 'GET', '/listings/categories', 'required', query: $query), $options);
        /**
         * @var list<array{
         *     id?: int,
         *     title?: string,
         *     page_title?: string|null,
         *     description?: string|null,
         *     slug?: string|null,
         *     listing_count?: int|null,
         *     url?: string|null,
         *     admin_url?: string|null,
         * }> $result
         */
        $result = Operation::field($response, 'categories');

        return $result;
    }

    /**
     * List listing metafields
     *
     * Returns the metafields attached to a listing.
     *
     * @param RequestOptions $options
     * @return list<Metafield>
     */
    public function listMetafields(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getMetafieldsRelatedToListing', 'GET', '/listings/' . Operation::segment($id) . '/metafields', 'required'), $options);
        /** @var list<Metafield> $result */
        $result = Operation::field($response, 'metafields');

        return $result;
    }

    /**
     * List order types
     *
     * Returns the order types of your marketplace (how a listing is sold or booked). Use a `url_token` as `order_type_url_token` when you create or update a listing. The list is paginated with `page` and `limit`, without a pagination block in the response.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return list<array{
     *     url_token?: string|null,
     *     title?: string,
     *     transaction_type?: string,
     *     admin_url?: string|null,
     * }>
     */
    public function listOrderTypes(array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('listListingOrderTypes', 'GET', '/listings/order_types', 'required', query: $query), $options);
        /**
         * @var list<array{
         *     url_token?: string|null,
         *     title?: string,
         *     transaction_type?: string,
         *     admin_url?: string|null,
         * }> $result
         */
        $result = Operation::field($response, 'orderTypes');

        return $result;
    }

    /**
     * List stock statuses
     *
     * Returns the stock statuses a listing can have: on sale (1) and sold out (2).
     *
     * @param RequestOptions $options
     * @return list<array{
     *     id?: int,
     *     label?: string,
     * }>
     */
    public function listStatuses(array $options = []): array
    {
        $response = $this->caller->call(new Call('listListingStatuses', 'GET', '/listings/statuses', 'required'), $options);
        /**
         * @var list<array{
         *     id?: int,
         *     label?: string,
         * }> $result
         */
        $result = Operation::field($response, 'statuses');

        return $result;
    }

    /**
     * Refresh listings in search
     *
     * Your listings are refreshed in your marketplace search each time they are saved. Use this endpoint only to resynchronise the search with your listings when some of them are missing or outdated in the search results. It processes online listings (published and approved), the least recently refreshed first, at most `limit` per call: call it again until `listingsReindexedCount` reaches `totalListingsToReindex`.
     *
     * @param array{
     *     scope?: string,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return array{
     *     totalListingsToReindex?: int,
     *     listingsReindexedCount?: int,
     *     duration?: int|float,
     * }
     */
    public function reindex(array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('reindexListings', 'GET', '/listings/reindex', 'required', query: $query), $options);
        /**
         * @var array{
         *     totalListingsToReindex?: int,
         *     listingsReindexedCount?: int,
         *     duration?: int|float,
         * } $result
         */
        $result = Operation::field($response, 'result');

        return $result;
    }

    /**
     * Search listings by criteria
     *
     * Returns a paginated list of your listings, newest first, filtered by the query parameters you send. Every query parameter other than `limit` is an exact-match filter on the listing field of the same name, for example `?user_id=4242&status=published`. A name that is not a listing field makes the request fail, and this includes `page`, `sort` and `fields`: to go through pages or select fields, use Get listings instead.
     *
     * @param array{
     *     limit?: int,
     *     user_id?: int,
     *     status?: string,
     * } $query
     * @param RequestOptions $options
     * @return Page<Listing, Pagination>
     */
    public function search(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('searchListings', 'GET', '/listings/search', 'required', query: $query), $options);
        /** @var Page<Listing, Pagination> $result */
        $result = Operation::page($response, 'listings');

        return $result;
    }

    /**
     * Update listing
     *
     * Changes the fields you send and leaves the others untouched. HTML in `description` is converted to plain text. Sending `images` (or `medias`) replaces all the images of the listing, in the order sent. An image sent back as it was read, as an object with its `id`, is kept as it is instead of being downloaded again, and its `alt` text is updated when the object carries one. Sending `variants` replaces the variants of the listing (see the `variants` field). You can change the order type with `order_type_url_token`. Sending `attributes` changes the attributes sent and keeps the others: a required attribute already filled in need not be sent again. The response has the HTTP status 200 whether or not the update succeeded: read `success`. Two exceptions answer HTTP 422, with nothing saved: an attribute value refused by its attribute, the refused values in `errors`; a field the listing cannot be saved with (a required attribute left empty, for instance), each one in `errors` with its `field`, `code` and `message`. An order type that the listing's category or its seller's group does not allow is refused the same way, with the allowed ones in `order_types`.
     *
     * @param ListingInput $body
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function update(int $id, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateListing', 'PATCH', '/listings/' . Operation::segment($id), 'required', body: $body), $options);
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
