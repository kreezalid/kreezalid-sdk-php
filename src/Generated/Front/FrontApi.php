<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Caller;

/**
 * The operations of the Front API, by group. The client adds the base address and the credentials.
 */
class FrontApi
{
    /**
     * Where the Front API answers on a marketplace's address.
     */
    public const BASE_PATH = '/front_api/v1';

    public const VERSION = '1.0';

    public readonly FrontAccount $account;
    public readonly FrontAuth $auth;
    public readonly FrontCarts $carts;
    public readonly FrontCatalog $catalog;
    public readonly FrontCategories $categories;
    public readonly FrontCheckout $checkout;
    public readonly FrontCheckoutAddresses $checkoutAddresses;
    public readonly FrontDirectories $directories;
    public readonly FrontListings $listings;
    public readonly FrontOrders $orders;
    public readonly FrontReviews $reviews;
    public readonly FrontWishlist $wishlist;

    /**
     * @internal
     */
    public function __construct(Caller $caller)
    {
        $this->account = new FrontAccount($caller);
        $this->auth = new FrontAuth($caller);
        $this->carts = new FrontCarts($caller);
        $this->catalog = new FrontCatalog($caller);
        $this->categories = new FrontCategories($caller);
        $this->checkout = new FrontCheckout($caller);
        $this->checkoutAddresses = new FrontCheckoutAddresses($caller);
        $this->directories = new FrontDirectories($caller);
        $this->listings = new FrontListings($caller);
        $this->orders = new FrontOrders($caller);
        $this->reviews = new FrontReviews($caller);
        $this->wishlist = new FrontWishlist($caller);
    }
}
