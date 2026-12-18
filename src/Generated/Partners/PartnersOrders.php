<?php

// Generated from partners-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Partners;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The orders operations of the Partners API.
 *
 * @phpstan-import-type Order from Models
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class PartnersOrders
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Retrieve order
     *
     * Returns one of the orders received by your vendor account.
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
     * Get orders
     *
     * Returns the orders received by your vendor account, most recent checkout first. Draft orders (carts that were never checked out) are left out unless you ask for them with `status=draft`. Reduce the payload by listing the fields you need in `fields`.
     *
     * @param array{
     *     id?: list<string>,
     *     status?: list<string>,
     *     cart_id?: int,
     *     customer_id?: int,
     *     order_number?: string,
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
     *     id?: list<string>,
     *     status?: list<string>,
     *     cart_id?: int,
     *     customer_id?: int,
     *     order_number?: string,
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
     * Update an order
     *
     * Updates one of the orders received by your vendor account, typically its `status` or `fulfillment_status`. `PUT /orders/{id}` behaves the same. Send the order fields to change, at the top level of the body or wrapped in an `order` object. The order always stays yours. To update order items, send them in `order_items` (or `items`), each with the `id` of an existing item of this order; every item of the list is updated.
     *
     * Only these order fields can be changed: `status`, `fulfillment_status`, `tracking_number`, `shipping_carrier`, `refusal_reason`, `external_id`, `note`, `note_attributes`, `tags`, `meta_data`; and on an order item: `status`, `refusal_reason`, `external_id`. Amounts (total, fees, payout, item prices) and every other field are read-only: a request carrying one is refused whole with HTTP status 403, and nothing is written.
     *
     * `status` must be one of: `draft`, `pending`, `new`, `accepted`, `shipped`, `service_provided`, `customer_confirmed`, `supplier_confirmed`, `declined`, `completed`, `failed`, `canceled`. `fulfillment_status` must be empty or one of: `started`, `scheduled`, `prepared`, `shipped`, `in_transit`, `available`, `delivered`, `executed`, `canceled`, `error`. Any other value is refused with HTTP status 404.
     *
     * When the order cannot be saved, the response still has HTTP status 200, with `success: false`. No notification is sent.
     *
     * @param array{
     *     status?: string,
     *     fulfillment_status?: string|null,
     *     order_items?: list<array{
     *         id: int,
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
