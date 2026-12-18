<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The notifications operations of the Admin API.
 *
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminNotifications
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Send a notification
     *
     * Sends one of the marketplace's e-mails about an order: `new_order_customer` (order confirmation to the customer), `new_order_supplier` (new order to the vendor), `order_accepted_customer`, `order_canceled_customer`, `order_canceled_supplier` (cancellation, to the vendor), `order_rejected_customer`, `order_shipping_fulfilment` (shipment to the customer) and `order_customer_confirmed` (reception confirmed, to the vendor). `object_id` is the order's identifier. Each call sends one e-mail: `type` takes a single value, so telling both the customer and the vendor takes one call per type, for instance `order_canceled_customer` then `order_canceled_supplier` for a cancellation.
     *
     * @param array{
     *     type: 'new_order_customer'|'new_order_supplier'|'order_accepted_customer'|'order_canceled_customer'|'order_canceled_supplier'|'order_shipping_fulfilment'|'order_rejected_customer'|'order_customer_confirmed',
     *     object_id: int,
     * } $body
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     data?: array{
     *         id?: int,
     *         object_id?: int,
     *         content?: array{
     *             subject?: string,
     *             body?: string,
     *         },
     *         created?: string,
     *         recipient?: string,
     *         transport?: string,
     *         type?: string,
     *     },
     * }
     */
    public function send(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('sendNotification', 'POST', '/notifications/send', 'required', body: $body), $options);
        /**
         * @var array{
         *     success?: bool,
         *     data?: array{
         *         id?: int,
         *         object_id?: int,
         *         content?: array{
         *             subject?: string,
         *             body?: string,
         *         },
         *         created?: string,
         *         recipient?: string,
         *         transport?: string,
         *         type?: string,
         *     },
         * } $result
         */
        $result = $response;

        return $result;
    }
}
