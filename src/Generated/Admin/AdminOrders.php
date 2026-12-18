<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The orders operations of the Admin API.
 *
 * @phpstan-import-type Metafield from Models
 * @phpstan-import-type Order from Models
 * @phpstan-import-type OrderMessage from Models
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminOrders
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Add order's metafields
     *
     * Adds one metafield, or several when you send an array of them. A metafield with the same `namespace` and `title` as an existing one of this order replaces its value. The metafield may also be wrapped in a `metafield` key.
     *
     * @param Metafield|list<Metafield> $body
     * @param RequestOptions $options
     * @return array{
     *     metafield?: list<Metafield>,
     *     metafields?: list<Metafield>,
     * }
     */
    public function addMetafields(int $id, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('addOrderMetafields', 'POST', '/orders/' . Operation::segment($id) . '/metafields', 'required', body: $body), $options);
        /**
         * @var array{
         *     metafield?: list<Metafield>,
         *     metafields?: list<Metafield>,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Create orders paid outside the marketplace
     *
     * For a checkout made somewhere else (your own shop, Shopify…) and paid with **the marketplace's Stripe account**. Send the buyer, what they bought and the Stripe payment: the orders are built as at checkout (prices, fees, stock, one order per seller), attached to the payment and sent the usual new-order e-mails. From then on they follow the usual workflow: the seller accepts the order and is paid from that payment. The payment is checked with Stripe: it must have succeeded, be captured, be in the listings' currency, cover the orders' total and not already pay another order. Needs Stripe Connect as the marketplace's payment provider.
     *
     * @param array{
     *     customer_id: int,
     *     items: list<array{
     *         listing_id: int,
     *         quantity?: int,
     *     }>,
     *     stripe_payment_id: string,
     * } $body
     * @param RequestOptions $options
     * @return list<Order>
     */
    public function create(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('createOrders', 'POST', '/orders', 'required', body: $body), $options);
        /** @var list<Order> $result */
        $result = Operation::field($response, 'orders');

        return $result;
    }

    /**
     * Delete an order
     *
     * Deletes an order. The answer has the HTTP status 200 even when no order has this identifier: check `success`.
     *
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function delete(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('deleteOrder', 'DELETE', '/orders/' . Operation::segment($id), 'required'), $options);
        /**
         * @var array{
         *     success?: bool,
         *     message?: string,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Delete an order message
     *
     * Deletes one message of an order.
     *
     * @param RequestOptions $options
     */
    public function deleteMessage(int $orderId, int $messageId, array $options = []): void
    {
        $this->caller->call(new Call('deleteOrderMessage', 'DELETE', '/orders/' . Operation::segment($orderId) . '/messages/' . Operation::segment($messageId), 'required'), $options);
    }

    /**
     * Retrieve order
     *
     * Retrieves an order from its unique identifier, with its items, customer and vendor.
     *
     * @param RequestOptions $options
     * @return Order
     */
    public function get(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getOrder', 'GET', '/orders/' . Operation::segment($id), 'required'), $options);
        /** @var Order $result */
        $result = Operation::field($response, 'order');

        return $result;
    }

    /**
     * Retrieve an order message
     *
     * Retrieves one message of an order.
     *
     * @param RequestOptions $options
     * @return OrderMessage
     */
    public function getMessage(int $orderId, int $messageId, array $options = []): array
    {
        $response = $this->caller->call(new Call('getOrderMessage', 'GET', '/orders/' . Operation::segment($orderId) . '/messages/' . Operation::segment($messageId), 'required'), $options);
        /** @var OrderMessage $result */
        $result = $response;

        return $result;
    }

    /**
     * Get orders
     *
     * Returns your orders, most recently checked out first, 25 per page by default. Draft orders (abandoned carts) are left out unless you ask for them with `status`.
     *
     * @param array{
     *     id?: string,
     *     status?: string,
     *     cart_id?: string,
     *     supplier_id?: string,
     *     customer_id?: string,
     *     order_number?: string,
     *     start_on_date?: string,
     *     'start_on_date[value]'?: string,
     *     'start_on_date[condition_type]'?: 'gt'|'gte'|'lt'|'lte'|'eq'|'notEq'|'like'|'notLike'|'in'|'notIn',
     *     page?: int,
     *     limit?: int,
     *     fields?: string,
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
     *     cart_id?: string,
     *     supplier_id?: string,
     *     customer_id?: string,
     *     order_number?: string,
     *     start_on_date?: string,
     *     'start_on_date[value]'?: string,
     *     'start_on_date[condition_type]'?: 'gt'|'gte'|'lt'|'lte'|'eq'|'notEq'|'like'|'notLike'|'in'|'notIn',
     *     limit?: int,
     *     fields?: string,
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
     * Get order's metafields
     *
     * Lists the metafields attached to an order.
     *
     * @param RequestOptions $options
     * @return list<Metafield>
     */
    public function listMetafields(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getOrderMetafields', 'GET', '/orders/' . Operation::segment($id) . '/metafields', 'required'), $options);
        /** @var list<Metafield> $result */
        $result = Operation::field($response, 'metafields');

        return $result;
    }

    /**
     * List order statuses
     *
     * Lists the order statuses, so that you know which values `status` takes. Use `label` as the value of `status`.
     *
     * @param RequestOptions $options
     * @return list<array{
     *     const?: string,
     *     label?: string,
     * }>
     */
    public function listStatuses(array $options = []): array
    {
        $response = $this->caller->call(new Call('listOrderStatuses', 'GET', '/orders/statuses', 'required'), $options);
        /**
         * @var list<array{
         *     const?: string,
         *     label?: string,
         * }> $result
         */
        $result = Operation::field($response, 'statuses');

        return $result;
    }

    /**
     * Update an order
     *
     * Updates the fields you send and leaves the others unchanged. You may also send them wrapped in an `order` key. No notification is sent: see Notifications. Check `success` in the response.
     *
     * @param array{
     *     status?: 'draft'|'pending'|'new'|'accepted'|'service_provided'|'shipped'|'customer_confirmed'|'supplier_confirmed'|'declined'|'completed'|'failed'|'canceled',
     *     fulfillment_status?: 'started'|'scheduled'|'prepared'|'shipped'|'in_transit'|'available'|'delivered'|'executed'|'canceled'|'error'|null,
     *     refusal_reason?: string,
     *     tracking_number?: string,
     *     order_items?: list<array{
     *         id: int,
     *         status?: string,
     *         refusal_reason?: string,
     *     }>,
     * } $body
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function update(int $id, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateOrder', 'PATCH', '/orders/' . Operation::segment($id), 'required', body: $body), $options);
        /**
         * @var array{
         *     success?: bool,
         *     message?: string,
         * } $result
         */
        $result = $response;

        return $result;
    }
}
