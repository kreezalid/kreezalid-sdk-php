<?php

// Generated from partners-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Partners;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The listings operations of the Partners API.
 *
 * @phpstan-import-type Listing from Models
 * @phpstan-import-type ListingCreateResult from Models
 * @phpstan-import-type ListingInput from Models
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class PartnersListings
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Create several listings
     *
     * Creates several listings in one call. Send a JSON array of listings: each one follows exactly the rules of `POST /listings` and is created, or refused, on its own. The response lists one outcome per listing, in the order they were sent, always with HTTP status 200; a listing refused for its attribute values carries them in `errors`.
     *
     * @param list<ListingInput> $body
     * @param RequestOptions $options
     * @return list<ListingCreateResult>
     */
    public function bulkCreate(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('bulkCreateListings', 'POST', '/listings/bulk', 'required', body: $body), $options);
        /** @var list<ListingCreateResult> $result */
        $result = Operation::field($response, 'responses');

        return $result;
    }

    /**
     * Create listing
     *
     * Creates a listing for your vendor account. `POST /listings/add` is an alias of this endpoint.
     *
     * `title`, `description`, `price` and `category_id` are required and must not be empty (a price of 0 is refused). Instead of `category_id` you can send `category` as an object holding either the category `id` or its exact `title`. Without `order_type_id` or `order_type_url_token`, the first order type that the category and the seller's group allow is used (see `GET /listings/order_types`). An order type sent that they do not allow is replaced by the only one they allow, or refused with HTTP 422 when they allow several.
     *
     * New listings are approved and published right away. To create a draft instead, send `is_online: 0` and no `status`.
     *
     * The response comes with HTTP status 200: check `success`, and read `message` for the reason of a refusal (a missing field, an unknown category, an invalid store reference, a validation error). The exception is an attribute value refused by its attribute: HTTP 422, nothing saved, the refused values in `errors`. An order type that the listing's category or its seller's group does not allow is refused the same way, with the allowed ones in `order_types`. When the marketplace has reached the number of listings it may hold, the listing is refused with HTTP 403 and `error` `listings_cap_reached`. When it has reached the number of sellers it may hold and your vendor account has no listing yet, it is refused the same way with `sellers_cap_reached`.
     *
     * @param ListingInput $body
     * @param RequestOptions $options
     * @return ListingCreateResult
     */
    public function create(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('addListing', 'POST', '/listings', 'required', body: $body), $options);
        /** @var ListingCreateResult $result */
        $result = $response;

        return $result;
    }

    /**
     * Delete listing
     *
     * Deletes one of your listings. When the deletion fails, the response still has HTTP status 200, with `success: false` and the message `Error. No listing deleted.`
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
     * Returns one of your listings, wrapped in a `product` key. Required yes/no attributes that have no value on the listing are filled in with their default value.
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
     * Returns a paginated list of your listings, most recent first. Filter the results with the query parameters below; each filter takes a single value, a comma-separated list or an array (`status[]=draft&status[]=archived`). Reduce the payload by listing the fields you need in `fields` (for example `/listings?category_id=5,9&fields=id,title,price`): when it is omitted, every field is returned. Required yes/no attributes that have no value on a listing are filled in with their default value.
     *
     * @param array{
     *     admin_status?: string,
     *     category_id?: string,
     *     fields?: string,
     *     order_type_id?: string,
     *     status?: string,
     *     page?: int,
     *     limit?: int,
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
     *     admin_status?: string,
     *     category_id?: string,
     *     fields?: string,
     *     order_type_id?: string,
     *     status?: string,
     *     limit?: int,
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
     * Lists every custom attribute the marketplace defines for listings, with the options of multiple-choice attributes. Send attribute values under the attribute's `alias` when you create or update a listing. The list is not paginated.
     *
     * @param RequestOptions $options
     * @return list<array{
     *     id?: int,
     *     alias?: string,
     *     title?: string,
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
     * List categories
     *
     * Lists the marketplace's listing categories. Use a category's `id` as `category_id` when you create or update a listing.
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
     *     slug?: string,
     *     listing_count?: int,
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
         *     slug?: string,
         *     listing_count?: int,
         * }> $result
         */
        $result = Operation::field($response, 'categories');

        return $result;
    }

    /**
     * List order types
     *
     * Lists the marketplace's order types, which define how a listing is ordered. Use an order type's `id` as `order_type_id`, or its `url_token` as `order_type_url_token`, when you create or update a listing.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return list<array{
     *     id?: int,
     *     url_token?: string,
     *     title?: string,
     *     transaction_type?: string,
     * }>
     */
    public function listOrderTypes(array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('listListingOrderTypes', 'GET', '/listings/order_types', 'required', query: $query), $options);
        /**
         * @var list<array{
         *     id?: int,
         *     url_token?: string,
         *     title?: string,
         *     transaction_type?: string,
         * }> $result
         */
        $result = Operation::field($response, 'orderTypes');

        return $result;
    }

    /**
     * Update listing
     *
     * Updates one of your listings. Send only the fields you change. `PUT /listings/{id}` behaves the same. The listing always stays yours, and its homepage placement (decided by the marketplace) is kept. Sending `images` replaces all the current images; sending `order_type_url_token` moves the listing to that order type. An approved listing moved into an order type whose listings the marketplace reviews goes back to its review (`admin_status` `waiting`).
     *
     * The fields the marketplace or the platform keeps (moderation, homepage, owner, pre-publication, counters…) are ignored, and so are the records the listing only points to (`category`, `order_type`, `user`): move the listing with `category_id` and `order_type_url_token`.
     *
     * Sending `attributes` changes the attributes sent and keeps the others: a required attribute already filled in need not be sent again.
     *
     * When the listing cannot be saved, the response still has HTTP status 200, with `success: false`. Two exceptions answer HTTP 422, with nothing saved: an attribute value refused by its attribute, the refused values in `errors`; a field the listing cannot be saved with (a required attribute left empty, for instance), each one in `errors` with its `field`, `code` and `message`. An order type that the listing's category or its seller's group does not allow is refused the same way, with the allowed ones in `order_types`.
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
