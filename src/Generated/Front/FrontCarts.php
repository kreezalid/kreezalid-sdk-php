<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The carts operations of the Front API.
 *
 * @phpstan-import-type Cart from Models
 * @phpstan-import-type CartShippingRate from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontCarts
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Add a listing to a cart
     *
     * Adds a published, approved listing to the cart, in the order of its vendor in this cart (the order is created when needed). Adding the same listing again with the same options, properties, variants and offer adds to the quantity of the existing item; any difference creates a separate item. The listing's available quantity is not checked. Works without a token for a guest cart; a member's cart only accepts that member's token. When you send a token and the cart is a guest cart, the cart (and the guest's other carts and orders) is attached to the signed-in member first.
     *
     * @param array{
     *     listing_id: int,
     *     quantity?: int,
     *     options?: array<string, mixed>,
     *     properties?: array<string, mixed>,
     *     addons?: list<int>,
     *     admin_addons?: list<int>,
     *     variants?: list<int>,
     *     ofid?: string,
     * } $body
     * @param RequestOptions $options
     * @return Cart
     */
    public function addItem(string $urlKey, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('addCartItem', 'POST', '/carts/' . Operation::segment($urlKey), 'optional', body: $body), $options);
        /** @var Cart $result */
        $result = Operation::field($response, 'cart');

        return $result;
    }

    /**
     * Create a cart
     *
     * Creates an empty, open cart in the marketplace's currency and returns its `url_key`, which addresses the cart in every other cart endpoint. With a token, the cart belongs to the signed-in member. Without one, it is a guest cart: anyone holding its `url_key` can use it, so keep the key private to the visitor. Send no request body: any field is refused.
     *
     * @param RequestOptions $options
     * @return Cart
     */
    public function create(array $options = []): array
    {
        $response = $this->caller->call(new Call('createCart', 'POST', '/carts', 'optional'), $options);
        /** @var Cart $result */
        $result = Operation::field($response, 'cart');

        return $result;
    }

    /**
     * Retrieve a cart and its content
     *
     * Returns the cart with its orders, their items and the cart's amounts. Works without a token for a guest cart. A cart that belongs to a member can only be read with that member's token. When you send a token and the cart is a guest cart, the cart (and the guest's other carts and orders) is attached to the signed-in member first.
     *
     * @param RequestOptions $options
     * @return Cart
     */
    public function get(string $urlKey, array $options = []): array
    {
        $response = $this->caller->call(new Call('getCart', 'GET', '/carts/' . Operation::segment($urlKey), 'optional'), $options);
        /** @var Cart $result */
        $result = Operation::field($response, 'cart');

        return $result;
    }

    /**
     * List the signed-in member's carts
     *
     * Returns every cart the signed-in member owns, whatever its state (closed carts included), without its content. A cart that has no key yet, which no route can open, is left out. To get a cart's orders, items and amounts, call GET /carts/{url_key}. The list is not paginated.
     *
     * @param RequestOptions $options
     * @return list<array{
     *     object?: string,
     *     id?: int,
     *     url_key?: string,
     *     cart_status?: string,
     *     customer_id?: int,
     *     tmp_customer_id?: int|null,
     *     order_count?: int,
     *     order_item_count?: int,
     *     currency?: string,
     *     created?: string,
     *     modified?: string,
     * }>
     */
    public function list(array $options = []): array
    {
        $response = $this->caller->call(new Call('listCarts', 'GET', '/carts', 'required'), $options);
        /**
         * @var list<array{
         *     object?: string,
         *     id?: int,
         *     url_key?: string,
         *     cart_status?: string,
         *     customer_id?: int,
         *     tmp_customer_id?: int|null,
         *     order_count?: int,
         *     order_item_count?: int,
         *     currency?: string,
         *     created?: string,
         *     modified?: string,
         * }> $result
         */
        $result = Operation::field($response, 'carts');

        return $result;
    }

    /**
     * List the shipping options of a cart's order
     *
     * Returns the shipping options the buyer can choose for one order of the cart that is not checked out yet, with the amount each would cost for that order. When the order's items belong to a logistic category, the options are the rates set for that category. Requires a token; a member's cart only accepts that member's token. When you send a token and the cart is a guest cart, the cart (and the guest's other carts and orders) is attached to the signed-in member first.
     *
     * @param RequestOptions $options
     * @return list<CartShippingRate>
     */
    public function listShippingMethods(string $urlKey, int $orderId, array $options = []): array
    {
        $response = $this->caller->call(new Call('listCartShippingMethods', 'GET', '/carts/' . Operation::segment($urlKey) . '/orders/' . Operation::segment($orderId) . '/available-shipping-methods', 'required'), $options);
        /** @var list<CartShippingRate> $result */
        $result = Operation::field($response, 'shipping_rates');

        return $result;
    }

    /**
     * Get how many units of a listing a cart holds
     *
     * Returns the total quantity of a listing across all the cart's items (every option and variant combined). Works without a token for a guest cart; a member's cart only accepts that member's token. When you send a token and the cart is a guest cart, the cart (and the guest's other carts and orders) is attached to the signed-in member first.
     *
     * @param RequestOptions $options
     */
    public function listingQuantity(string $urlKey, int $listingId, array $options = []): int
    {
        $response = $this->caller->call(new Call('getCartListingQuantity', 'GET', '/carts/' . Operation::segment($urlKey) . '/listings/' . Operation::segment($listingId) . '/quantity', 'optional'), $options);
        /** @var int $result */
        $result = Operation::field($response, 'quantity');

        return $result;
    }

    /**
     * Remove an item from a cart
     *
     * Removes one item of the cart, whatever its quantity, with its add-ons. Works without a token for a guest cart; a member's cart only accepts that member's token. When you send a token and the cart is a guest cart, the cart (and the guest's other carts and orders) is attached to the signed-in member first.
     *
     * @param RequestOptions $options
     * @return Cart
     */
    public function removeItem(string $urlKey, int $orderItemId, array $options = []): array
    {
        $response = $this->caller->call(new Call('removeCartItem', 'DELETE', '/carts/' . Operation::segment($urlKey) . '/order_items/' . Operation::segment($orderItemId), 'optional'), $options);
        /** @var Cart $result */
        $result = Operation::field($response, 'cart');

        return $result;
    }

    /**
     * Set the checkout address of a cart
     *
     * Uses one of the signed-in member's checkout addresses as both the billing and the shipping address of the cart and of every order in it still to be paid; a placed order keeps its address. `PATCH` on the same path does the same. Requires a token. When you send a token and the cart is a guest cart, the cart (and the guest's other carts and orders) is attached to the signed-in member first.
     *
     * @param RequestOptions $options
     * @return Cart
     */
    public function setCheckoutAddress(string $urlKey, int $checkoutAddressId, array $options = []): array
    {
        $response = $this->caller->call(new Call('setCartCheckoutAddress', 'PUT', '/carts/' . Operation::segment($urlKey) . '/checkout-addresses/' . Operation::segment($checkoutAddressId), 'required'), $options);
        /** @var Cart $result */
        $result = Operation::field($response, 'cart');

        return $result;
    }

    /**
     * Choose the shipping method of a cart's order
     *
     * Sets the shipping method of one order of the cart and updates its shipping price. The method must be one every listing of the order offers, online, with a rate for the order's logistic category when it has one; any other is refused with `422`. When a custom shipping amount was forced on the order, any shipping method is accepted and only its name changes; the forced amount stays. Works without a token. When you send a token and the cart is a guest cart, the cart (and the guest's other carts and orders) is attached to the signed-in member first.
     *
     * @param array{
     *     shipping_method_id: int,
     * } $body
     * @param RequestOptions $options
     * @return Cart
     */
    public function setShippingMethod(string $urlKey, int $orderId, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateCartShippingMethod', 'PATCH', '/carts/' . Operation::segment($urlKey) . '/orders/' . Operation::segment($orderId) . '/shipping-method', 'optional', body: $body), $options);
        /** @var Cart $result */
        $result = Operation::field($response, 'cart');

        return $result;
    }

    /**
     * Change the quantity of a cart item
     *
     * Sets the quantity of one item of the cart (it replaces the quantity, it does not add to it) and recomputes the item's amount from the price recorded when the item was added. When the listing's order type lets the buyer choose a quantity with the stock followed, the quantity must lie between the listing's minimum quantity and what is left in stock, as in the marketplace's own cart. Works without a token for a guest cart; a member's cart only accepts that member's token. When you send a token and the cart is a guest cart, the cart (and the guest's other carts and orders) is attached to the signed-in member first.
     *
     * @param array{
     *     quantity: int,
     * } $body
     * @param RequestOptions $options
     * @return Cart
     */
    public function updateItem(string $urlKey, int $orderItemId, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateCartItem', 'PUT', '/carts/' . Operation::segment($urlKey) . '/order_items/' . Operation::segment($orderItemId), 'optional', body: $body), $options);
        /** @var Cart $result */
        $result = Operation::field($response, 'cart');

        return $result;
    }
}
