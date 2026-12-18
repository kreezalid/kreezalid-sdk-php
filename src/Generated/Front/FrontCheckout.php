<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The checkout operations of the Front API.
 *
 * @phpstan-import-type Checkout from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontCheckout
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Pay a cart with the card collected by Stripe.js
     *
     * Holds each order's amount on the card, as the storefront does (one hold per seller's order), and places the orders whose hold succeeded. The amounts are read from the orders by the server. The answer is `placed` once every order is placed (the cart is then closed), or `requires_action` when the bank asks for 3-D Secure: run `stripe.handleNextAction({clientSecret})` for each of `payments`, then call this route again without `payment_method`. Calling it again is safe: an order already held is read again at Stripe, never held twice, and an order already placed stays as it is; on a closed cart, the answer is `placed`. After a refused card or an abandoned 3-D Secure, nothing is placed for that order and the cart stays open: send another `payment_method`.
     *
     * @param array{
     *     payment_method?: string,
     * }|null $body Left out, no body is sent.
     * @param RequestOptions $options
     * @return Checkout
     */
    public function confirm(string $urlKey, ?array $body = null, array $options = []): array
    {
        $response = $this->caller->call(new Call('confirmCartCheckout', 'POST', '/carts/' . Operation::segment($urlKey) . '/checkout/confirm', 'required', body: $body), $options);
        /** @var Checkout $result */
        $result = Operation::field($response, 'checkout');

        return $result;
    }

    /**
     * Read what a cart's payment needs
     *
     * Returns the amount to pay, read from the orders, the terms the buyer must accept, the Stripe publishable key, and what stops the payment (`blockers`), each with the order or line it is about. Nothing is changed. Requires the token of the member who owns the cart; a guest cart is attached to that member first.
     *
     * @param RequestOptions $options
     * @return Checkout
     */
    public function get(string $urlKey, array $options = []): array
    {
        $response = $this->caller->call(new Call('getCartCheckout', 'GET', '/carts/' . Operation::segment($urlKey) . '/checkout', 'required'), $options);
        /** @var Checkout $result */
        $result = Operation::field($response, 'checkout');

        return $result;
    }

    /**
     * Start paying a cart
     *
     * Runs the storefront's checks, records the buyer's acceptance of the terms and starts the payment. An order with nothing to pay is placed at once; when nothing is left to pay, the answer is `placed` and the cart is closed. Otherwise the answer is `requires_payment_method`, with a SetupIntent secret: collect the card with `stripe.confirmCardSetup()`, then send its `payment_method` to POST /carts/{url_key}/checkout/confirm. Calling it again starts again, with a new SetupIntent.
     *
     * @param array{
     *     accept_terms?: bool,
     *     accept_seller_terms?: list<int>,
     *     message?: string,
     * }|null $body Left out, no body is sent.
     * @param RequestOptions $options
     * @return Checkout
     */
    public function start(string $urlKey, ?array $body = null, array $options = []): array
    {
        $response = $this->caller->call(new Call('startCartCheckout', 'POST', '/carts/' . Operation::segment($urlKey) . '/checkout', 'required', body: $body), $options);
        /** @var Checkout $result */
        $result = Operation::field($response, 'checkout');

        return $result;
    }
}
