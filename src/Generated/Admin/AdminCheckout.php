<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The checkout operations of the Admin API.
 *
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminCheckout
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Confirm a payment authorization
     *
     * Call it once your own checkout has authorized the customer's payment. The orders are placed as the marketplace's own checkout places them: marked as paid by authorization with your active payment gateway, their stock taken, the customer and the vendor notified. The cart is closed, and the checkout is recorded with your transaction identifier. Only a cart that is not closed yet, or an order still in `draft`, can be confirmed.
     *
     * @param array{
     *     checkout_entity_type: 'cart'|'order',
     *     checkout_entity_id: string,
     *     transaction_id: string,
     *     tos_acceptance_at: string,
     *     customer_checkout_message?: string,
     *     request?: string,
     *     response?: string,
     *     note?: string,
     * } $body
     * @param RequestOptions $options
     * @return array{
     *     code?: int,
     *     status?: string,
     *     message?: string,
     *     cart?: array<string, mixed>,
     *     order?: array<string, mixed>,
     * }
     */
    public function confirmPreauthorization(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('confirmCheckoutPreauthorization', 'POST', '/checkout/preauth-success', 'required', body: $body), $options);
        /**
         * @var array{
         *     code?: int,
         *     status?: string,
         *     message?: string,
         *     cart?: array<string, mixed>,
         *     order?: array<string, mixed>,
         * } $result
         */
        $result = $response;

        return $result;
    }
}
