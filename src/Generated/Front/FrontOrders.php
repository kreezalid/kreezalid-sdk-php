<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The orders operations of the Front API.
 *
 * @phpstan-import-type Order from Models
 * @phpstan-import-type OrderAttachment from Models
 * @phpstan-import-type OrderMessage from Models
 * @phpstan-import-type OrderTransaction from Models
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontOrders
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Attach a file to an order
     *
     * Attaches a file to an order. The signed-in member must be the customer or the vendor of the order. Send the file either as a public link in `url` (the file is downloaded and stored) or inline in `file` as a base64 data URI, not both. Accepted types: PDF, JPEG, PNG and GIF; any other answers `422`. The stored file gets a public link, returned in `url`.
     *
     * @param array{
     *     type: 'USER_MANUAL'|'WARRANTY'|'CERTIFICATES'|'DELIVERY_BILL'|'CUSTOMER_INVOICE'|'OTHER',
     *     name?: string,
     *     url?: string,
     *     file?: string,
     * } $body
     * @param RequestOptions $options
     * @return OrderAttachment
     */
    public function addAttachment(int $orderId, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('addOrderAttachment', 'POST', '/orders/' . Operation::segment($orderId) . '/attachments', 'required', body: $body), $options);
        /** @var OrderAttachment $result */
        $result = Operation::field($response, 'attachment');

        return $result;
    }

    /**
     * Delete an attachment of an order
     *
     * Deletes one file attached to an order. The signed-in member must be the customer or the vendor of the order; either of them can delete any attachment of the order.
     *
     * @param RequestOptions $options
     */
    public function deleteAttachment(int $orderId, int $attachmentId, array $options = []): void
    {
        $this->caller->call(new Call('deleteOrderAttachment', 'DELETE', '/orders/' . Operation::segment($orderId) . '/attachments/' . Operation::segment($attachmentId), 'required'), $options);
    }

    /**
     * Get one of your orders
     *
     * Returns one order of the signed-in member, who must be its customer or its vendor.
     *
     * @param RequestOptions $options
     * @return Order
     */
    public function get(int $orderId, array $options = []): array
    {
        $response = $this->caller->call(new Call('getOrder', 'GET', '/orders/' . Operation::segment($orderId), 'required'), $options);
        /** @var Order $result */
        $result = Operation::field($response, 'order');

        return $result;
    }

    /**
     * Get an attachment of an order
     *
     * Returns one file attached to an order. The signed-in member must be the customer or the vendor of the order. The file is in `attachment`; it is also in `attachement`, the misspelt key of the first versions, deprecated: it will be removed.
     *
     * @param RequestOptions $options
     * @return OrderAttachment
     */
    public function getAttachment(int $orderId, int $attachmentId, array $options = []): array
    {
        $response = $this->caller->call(new Call('getOrderAttachment', 'GET', '/orders/' . Operation::segment($orderId) . '/attachments/' . Operation::segment($attachmentId), 'required'), $options);
        /** @var OrderAttachment $result */
        $result = Operation::field($response, 'attachment');

        return $result;
    }

    /**
     * Get a message of an order
     *
     * Returns one message of the conversation of an order. The signed-in member must be the customer or the vendor of the order.
     *
     * @param RequestOptions $options
     * @return OrderMessage
     */
    public function getMessage(int $orderId, int $messageId, array $options = []): array
    {
        $response = $this->caller->call(new Call('getOrderMessage', 'GET', '/orders/' . Operation::segment($orderId) . '/messages/' . Operation::segment($messageId), 'required'), $options);
        /** @var OrderMessage $result */
        $result = Operation::field($response, 'message');

        return $result;
    }

    /**
     * Get a payment record of an order
     *
     * Returns one payment record of an order. The signed-in member must be the customer or the vendor of the order.
     *
     * @param RequestOptions $options
     * @return OrderTransaction
     */
    public function getTransaction(int $orderId, int $transactionId, array $options = []): array
    {
        $response = $this->caller->call(new Call('getOrderTransaction', 'GET', '/orders/' . Operation::segment($orderId) . '/transactions/' . Operation::segment($transactionId), 'required'), $options);
        /** @var OrderTransaction $result */
        $result = Operation::field($response, 'transaction');

        return $result;
    }

    /**
     * List your orders
     *
     * Returns the orders of the signed-in member: the orders they placed as a customer and the orders they received as a vendor, most recent checkout first. Draft orders are left out unless you ask for them with `status`; a vendor never gets the orders not placed yet (`draft`, `pending`), which are the buyer's cart and payment in progress. The filters combine with AND.
     *
     * @param array{
     *     id?: string,
     *     status?: string,
     *     order_number?: string,
     *     cart_id?: string,
     *     supplier_id?: string,
     *     customer_id?: string,
     *     start_on_date?: string,
     *     fields?: string,
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return Page<Order, Pagination>
     */
    public function list(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('getOrders', 'GET', '/orders', 'required', query: $query), $options);
        /** @var Page<Order, Pagination> $result */
        $result = Operation::page($response, 'orders');

        return $result;
    }

    /**
     * Every item of orders->list(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     id?: string,
     *     status?: string,
     *     order_number?: string,
     *     cart_id?: string,
     *     supplier_id?: string,
     *     customer_id?: string,
     *     start_on_date?: string,
     *     fields?: string,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, Order, mixed, void>
     */
    public function iterate(array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, Order, mixed, void> $result */
        $result = Operation::iterate(fn (int $page) => $this->list([...$query, 'page' => $page], $options));

        return $result;
    }

    /**
     * List the attachments of an order
     *
     * Returns the files attached to an order. The signed-in member must be the customer or the vendor of the order. Results are paged, 25 per page by default; the response carries no paging information.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return list<OrderAttachment>
     */
    public function listAttachments(int $orderId, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('listOrderAttachments', 'GET', '/orders/' . Operation::segment($orderId) . '/attachments', 'required', query: $query), $options);
        /** @var list<OrderAttachment> $result */
        $result = Operation::field($response, 'attachments');

        return $result;
    }

    /**
     * List the messages of an order
     *
     * Returns every message of the conversation of an order, in `messages` (empty when there is none). The signed-in member must be the customer or the vendor of the order.
     *
     * @param RequestOptions $options
     * @return list<OrderMessage>
     */
    public function listMessages(int $orderId, array $options = []): array
    {
        $response = $this->caller->call(new Call('listOrderMessages', 'GET', '/orders/' . Operation::segment($orderId) . '/messages', 'required'), $options);
        /** @var list<OrderMessage> $result */
        $result = Operation::field($response, 'messages');

        return $result;
    }

    /**
     * List the payment records of an order
     *
     * Returns the payment records of an order, in `transactions`. The signed-in member must be the customer or the vendor of the order. An order without any record answers an empty list.
     *
     * @param RequestOptions $options
     * @return list<OrderTransaction>
     */
    public function listTransactions(int $orderId, array $options = []): array
    {
        $response = $this->caller->call(new Call('listOrderTransactions', 'GET', '/orders/' . Operation::segment($orderId) . '/transactions', 'required'), $options);
        /** @var list<OrderTransaction> $result */
        $result = Operation::field($response, 'transactions');

        return $result;
    }

    /**
     * Post a message on an order
     *
     * Adds a message to the conversation of an order, written by the signed-in member, who must be the customer or the vendor of the order. The author's `role` is set from the order: a member writes as the customer or as the vendor they are, never as the marketplace.
     *
     * @param array{
     *     subject?: string,
     *     content?: string,
     *     role?: int,
     * } $body
     * @param RequestOptions $options
     * @return OrderMessage
     */
    public function sendMessage(int $orderId, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('sendOrderMessage', 'POST', '/orders/' . Operation::segment($orderId) . '/messages', 'required', body: $body), $options);
        /** @var OrderMessage $result */
        $result = Operation::field($response, 'message');

        return $result;
    }

    /**
     * Update one of your orders
     *
     * Updates an order of the signed-in member, who must be its customer or its vendor. Send the fields to change, at the top level or wrapped in an `order` object. The customer may only set `status` to `customer_confirmed`. The vendor may set `status` to `accepted`, `declined`, `shipped`, `service_provided` or `canceled`, each from the statuses their order page allows it from, and change `fulfillment_status`, `tracking_number`, `shipping_carrier`, `refusal_reason`, `external_id`, `note`, `note_attributes`, `tags` and `meta_data`; on items, `status`, `refusal_reason` and `external_id`. No amount can be changed. Any other field or status answers `403`; an unknown status `422`. Each status has the effects it has on the order pages. Accepting (a new order, nothing else sent) captures the payment and tells the buyer; when the payment cannot be taken, nothing changes and the `422` says why in `reason`. Declining (a new order, `refusal_reason` required) and cancelling (an accepted order, `refusal_reason` optional) refund the buyer and tell them by e-mail; no other field may be sent with them. Shipping records the date and tells the buyer, with the `tracking_number` and `shipping_carrier` sent. The buyer confirming a shipped order tells the vendor. To accept some items of a new order and decline the others, send every item with its `status`, `accepted` or `declined`, a `refusal_reason` for each declined one, and the order `status` as `accepted` or not at all: the declined items are refunded, the rest captured, the buyer told. This needs Stripe Connect Standard and an order of several items (`403` `feature_unavailable` otherwise). An item's status cannot change once the order is answered. An item sent that is not one of the order's answers `422`, nothing saved.
     *
     * @param array{
     *     order?: array<string, mixed>,
     *     status?: 'accepted'|'shipped'|'service_provided'|'customer_confirmed'|'declined'|'canceled',
     *     fulfillment_status?: 'started'|'scheduled'|'prepared'|'shipped'|'in_transit'|'available'|'delivered'|'executed'|'canceled'|'error'|null,
     *     order_items?: list<array{
     *         id: int,
     *         ...
     *     }>,
     * } $body
     * @param RequestOptions $options
     * @return Order
     */
    public function update(int $orderId, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateOrder', 'PATCH', '/orders/' . Operation::segment($orderId), 'required', body: $body), $options);
        /** @var Order $result */
        $result = Operation::field($response, 'order');

        return $result;
    }
}
