<?php

// Generated from partners-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Partners;

use Kreezalid\Core\Caller;

/**
 * The operations of the Partners API, by group. The client adds the base address and the credentials.
 */
class PartnersApi
{
    /**
     * Where the Partners API answers on a marketplace's address.
     */
    public const BASE_PATH = '/api/partners/v1';

    public const VERSION = '1.0';

    public readonly PartnersListings $listings;
    public readonly PartnersOrders $orders;
    public readonly PartnersShippingRates $shippingRates;
    public readonly PartnersStores $stores;

    /**
     * @internal
     */
    public function __construct(Caller $caller)
    {
        $this->listings = new PartnersListings($caller);
        $this->orders = new PartnersOrders($caller);
        $this->shippingRates = new PartnersShippingRates($caller);
        $this->stores = new PartnersStores($caller);
    }
}
