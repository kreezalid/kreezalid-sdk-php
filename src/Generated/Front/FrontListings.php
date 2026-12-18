<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The listings operations of the Front API.
 *
 * @phpstan-import-type Listing from Models
 * @phpstan-import-type ListingAsset from Models
 * @phpstan-import-type ListingAttachment from Models
 * @phpstan-import-type ListingAttribute from Models
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type PublicationFee from Models
 * @phpstan-import-type RelatedListing from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontListings
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Create a listing
     *
     * Creates a listing owned by the signed-in member. Any `user_id` you send is ignored. The listing gets the order type you name with `order_type_id` or `order_type_url_token`, or else the first one that the category and your group allow. One they do not allow is replaced by the only one they allow, or refused with status 422 when they allow several. Its currency and whether it requires shipping come from that order type. Unless you send `status`, it is published; its moderation status is `waiting` when the order type requires approval and `approved` otherwise. A listing refused is answered `422`, nothing saved, each field refused in `errors`: a missing title, a required attribute left empty, an attribute value refused by its attribute, an order type the listing's category or its seller's group does not allow (with the allowed ones in `order_types`). When the marketplace has reached the number of listings its offer includes, the listing is refused with status 403 (`listings_cap_reached`). When it has reached the number of sellers its offer includes, a member who has no listing yet is refused the same way (`sellers_cap_reached`). `can_create_listing` on `GET /auth/me` says so ahead.
     *
     * @param array{
     *     title: string,
     *     description?: string,
     *     category_id?: int,
     *     order_type_id?: int,
     *     order_type_url_token?: string,
     *     price?: int|float,
     *     sku?: string,
     *     quantity?: int,
     *     external_id?: string,
     *     location?: string,
     *     city?: string,
     *     state?: string,
     *     country?: string,
     *     lat?: int|float,
     *     lng?: int|float,
     *     weight?: int|float,
     *     visibility?: 'both'|'catalog'|'search'|'none',
     *     status?: 'draft'|'published'|'archived',
     *     tags?: list<string>,
     *     attributes?: array<string, mixed>,
     *     images?: list<string>,
     * } $body
     * @param RequestOptions $options
     * @return array{
     *     listing: Listing,
     *     publication_fee: PublicationFee|null,
     * }
     */
    public function create(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('createListing', 'POST', '/listings', 'required', body: $body), $options);
        /**
         * @var array{
         *     listing: Listing,
         *     publication_fee: PublicationFee|null,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Get one of your listings
     *
     * Returns a listing of the signed-in member, whatever its state, with what only its vendor sees (the attribute values kept for the vendor and the administrators). A listing of another member is answered 404, as one that does not exist: read it from the catalogue (`GET /catalog/listings/{listing_id}`).
     *
     * @param RequestOptions $options
     * @return Listing
     */
    public function get(int $listingId, array $options = []): array
    {
        $response = $this->caller->call(new Call('getListing', 'GET', '/listings/' . Operation::segment($listingId), 'required'), $options);
        /** @var Listing $result */
        $result = Operation::field($response, 'listing');

        return $result;
    }

    /**
     * Get a document of a listing
     *
     * Returns one document attached to a listing, in `attachment`. The same document is also in `attachement`, the misspelt key of the first versions, deprecated: it will be removed. Works without an access token for a listing of the catalogue (see `GET /catalog/listings/{listing_id}`); the signed-in member also reads those of their own listings.
     *
     * @param RequestOptions $options
     * @return ListingAttachment
     */
    public function getAttachment(int $listingId, int $attachmentId, array $options = []): array
    {
        $response = $this->caller->call(new Call('getListingAttachment', 'GET', '/listings/' . Operation::segment($listingId) . '/attachments/' . Operation::segment($attachmentId), 'optional'), $options);
        /** @var ListingAttachment $result */
        $result = Operation::field($response, 'attachment');

        return $result;
    }

    /**
     * List your listings
     *
     * Returns the listings of the signed-in member, whatever their state (drafts, waiting for approval, refused, archived), newest first, 25 per page: what a vendor manages. To browse the listings the marketplace shows to everyone, search the catalogue (`GET /catalog/listings`).
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     *     fields?: string,
     * } $query
     * @param RequestOptions $options
     * @return Page<Listing, Pagination>
     */
    public function list(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('listListings', 'GET', '/listings', 'required', query: $query), $options);
        /** @var Page<Listing, Pagination> $result */
        $result = Operation::page($response, 'listings');

        return $result;
    }

    /**
     * Every item of listings->list(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     limit?: int,
     *     fields?: string,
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
     * List the digital files of one of your listings
     *
     * Returns the downloadable files delivered to buyers of a listing of the signed-in member.
     *
     * @param RequestOptions $options
     * @return list<ListingAsset>
     */
    public function listAssets(int $listingId, array $options = []): array
    {
        $response = $this->caller->call(new Call('listListingAssets', 'GET', '/listings/' . Operation::segment($listingId) . '/assets', 'required'), $options);
        /** @var list<ListingAsset> $result */
        $result = Operation::field($response, 'assets');

        return $result;
    }

    /**
     * List the documents of a listing
     *
     * Returns the documents attached to a listing, 25 per page. The response carries no paging information. Works without an access token for a listing of the catalogue (see `GET /catalog/listings/{listing_id}`); the signed-in member also reads those of their own listings.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return list<ListingAttachment>
     */
    public function listAttachments(int $listingId, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('listListingAttachments', 'GET', '/listings/' . Operation::segment($listingId) . '/attachments', 'optional', query: $query), $options);
        /** @var list<ListingAttachment> $result */
        $result = Operation::field($response, 'attachments');

        return $result;
    }

    /**
     * List the listing attributes
     *
     * Returns the custom fields the marketplace defines for its listings, sorted by `sort_priority`, 75 per page, except those it keeps for its admins. Works without an access token; a token changes nothing.
     *
     * @param array{
     *     tags?: string,
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return Page<ListingAttribute, Pagination>
     */
    public function listAttributes(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('listListingAttributes', 'GET', '/listings/attributes', 'optional', query: $query), $options);
        /** @var Page<ListingAttribute, Pagination> $result */
        $result = Operation::page($response, 'attributes');

        return $result;
    }

    /**
     * Every item of listings->listAttributes(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     tags?: string,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, ListingAttribute, mixed, void>
     */
    public function iterateAttributes(array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, ListingAttribute, mixed, void> $result */
        $result = Operation::iterate(fn (int $page) => $this->listAttributes([...$query, 'page' => $page], $options));

        return $result;
    }

    /**
     * List the relationships of a listing
     *
     * Returns the relationships from a parent listing, sorted by `sort_priority`. Only the relationships are returned, not the related listings themselves. Works without an access token for a listing of the catalogue (see `GET /catalog/listings/{listing_id}`); the signed-in member also reads those of their own listings.
     *
     * @param array{
     *     type?: 'up-sell'|'cross-sell'|'other',
     * } $query
     * @param RequestOptions $options
     * @return list<RelatedListing>
     */
    public function listRelated(int $listingId, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('listRelatedListings', 'GET', '/listings/' . Operation::segment($listingId) . '/related', 'optional', query: $query), $options);
        /** @var list<RelatedListing> $result */
        $result = Operation::field($response, 'relationships');

        return $result;
    }

    /**
     * Update one of your listings
     *
     * Updates a listing of the signed-in member. Only the fields you send change. `id` and `user_id` are ignored. Sending `attributes` changes the attributes sent and keeps the others: a required attribute already filled in need not be sent again. An update refused is answered `422`, nothing saved, each field refused in `errors`: a required attribute left empty, an attribute value refused by its attribute, a price under the minimum, an order type the listing's category or its seller's group does not allow (with the allowed ones in `order_types`).
     *
     * @param array{
     *     title?: string,
     *     description?: string,
     *     category_id?: int,
     *     order_type_url_token?: string,
     *     price?: int|float,
     *     sku?: string,
     *     quantity?: int,
     *     external_id?: string,
     *     location?: string,
     *     city?: string,
     *     country?: string,
     *     status?: 'draft'|'published'|'archived',
     *     visibility?: 'both'|'catalog'|'search'|'none',
     *     attributes?: array<string, mixed>,
     *     tags?: list<string>,
     *     medias?: list<string>,
     * } $body
     * @param RequestOptions $options
     * @return array{
     *     listing: Listing,
     *     publication_fee: PublicationFee|null,
     * }
     */
    public function update(int $listingId, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateListing', 'PATCH', '/listings/' . Operation::segment($listingId), 'required', body: $body), $options);
        /**
         * @var array{
         *     listing: Listing,
         *     publication_fee: PublicationFee|null,
         * } $result
         */
        $result = $response;

        return $result;
    }
}
