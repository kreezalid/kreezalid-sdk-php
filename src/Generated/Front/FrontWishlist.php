<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The wishlist operations of the Front API.
 *
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type WishlistItem from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontWishlist
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Add to the wishlist
     *
     * Saves a listing (by default) or a vendor (`type=vendor`) in the signed-in member's wishlist. An item already in the wishlist is a success too. An item that does not exist answers `404`.
     *
     * @param array{
     *     item_id?: int,
     *     listing_id?: int,
     *     type?: 'listing'|'vendor',
     * } $body
     * @param RequestOptions $options
     */
    public function add(array $body, array $options = []): void
    {
        $this->caller->call(new Call('addWishlistItem', 'POST', '/wishlists', 'required', body: $body), $options);
    }

    /**
     * Check whether an item is in the wishlist
     *
     * Tells whether a listing (by default) or a vendor (`type=vendor`) is in the signed-in member's wishlist. The answer is `{"exists": true}` or `false`.
     *
     * @param array{
     *     type?: 'listing'|'vendor',
     * } $query
     * @param RequestOptions $options
     */
    public function has(int $itemId, array $query = [], array $options = []): bool
    {
        $response = $this->caller->call(new Call('checkWishlistItem', 'GET', '/wishlists/' . Operation::segment($itemId) . '/check', 'required', query: $query), $options);
        /** @var bool $result */
        $result = Operation::field($response, 'exists');

        return $result;
    }

    /**
     * List the signed-in member's wishlist
     *
     * Returns the listings (by default) or the vendors (`type=vendor`) saved in the signed-in member's wishlist, one page at a time. Listings that are no longer online and vendors that are no longer active are left out.
     *
     * @param array{
     *     type?: 'listing'|'vendor',
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return Page<WishlistItem, Pagination>
     */
    public function list(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('listWishlistItems', 'GET', '/wishlists', 'required', query: $query), $options);
        /** @var Page<WishlistItem, Pagination> $result */
        $result = Operation::page($response, 'wishlists');

        return $result;
    }

    /**
     * Every item of wishlist->list(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     type?: 'listing'|'vendor',
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, WishlistItem, mixed, void>
     */
    public function iterate(array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, WishlistItem, mixed, void> $result */
        $result = Operation::iterate(fn (int $page) => $this->list([...$query, 'page' => $page], $options));

        return $result;
    }

    /**
     * Remove from the wishlist
     *
     * Removes a listing (by default) or a vendor (`type=vendor`) from the signed-in member's wishlist. An item that is not in the wishlist answers `404`.
     *
     * @param array{
     *     type?: 'listing'|'vendor',
     * } $query
     * @param RequestOptions $options
     */
    public function remove(int $itemId, array $query = [], array $options = []): void
    {
        $this->caller->call(new Call('removeWishlistItem', 'DELETE', '/wishlists/' . Operation::segment($itemId), 'required', query: $query), $options);
    }
}
