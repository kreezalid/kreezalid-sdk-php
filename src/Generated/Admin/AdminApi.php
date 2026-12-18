<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Caller;

/**
 * The operations of the Admin API, by group. The client adds the base address and the credentials.
 */
class AdminApi
{
    /**
     * Where the Admin API answers on a marketplace's address.
     */
    public const BASE_PATH = '/api/v1';

    public const VERSION = '1.0';

    public readonly AdminAddOns $addOns;
    public readonly AdminCategories $categories;
    public readonly AdminCheckout $checkout;
    public readonly AdminCheckoutRedirects $checkoutRedirects;
    public readonly AdminCollectionModels $collectionModels;
    public readonly AdminCollections $collections;
    public readonly AdminEvents $events;
    public readonly AdminListings $listings;
    public readonly AdminNotifications $notifications;
    public readonly AdminOrders $orders;
    public readonly AdminPaymentGateways $paymentGateways;
    public readonly AdminShippingRates $shippingRates;
    public readonly AdminUsers $users;
    public readonly AdminVariants $variants;

    /**
     * @internal
     */
    public function __construct(Caller $caller)
    {
        $this->addOns = new AdminAddOns($caller);
        $this->categories = new AdminCategories($caller);
        $this->checkout = new AdminCheckout($caller);
        $this->checkoutRedirects = new AdminCheckoutRedirects($caller);
        $this->collectionModels = new AdminCollectionModels($caller);
        $this->collections = new AdminCollections($caller);
        $this->events = new AdminEvents($caller);
        $this->listings = new AdminListings($caller);
        $this->notifications = new AdminNotifications($caller);
        $this->orders = new AdminOrders($caller);
        $this->paymentGateways = new AdminPaymentGateways($caller);
        $this->shippingRates = new AdminShippingRates($caller);
        $this->users = new AdminUsers($caller);
        $this->variants = new AdminVariants($caller);
    }
}
