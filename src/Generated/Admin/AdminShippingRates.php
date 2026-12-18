<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The shippingRates operations of the Admin API.
 *
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type ShippingRates from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminShippingRates
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Create a shipping rate
     *
     * Creates a shipping rate. The answer always has the HTTP status 200: check `success`.
     *
     * @param array{
     *     title?: string,
     *     description?: string,
     *     cart_info?: string,
     *     price?: int|float,
     *     step_price?: int|float,
     *     always_selected?: bool,
     *     is_online?: bool,
     *     pickup_delivery?: bool,
     *     shipping_fees_paid_out_to_supplier?: bool,
     *     apply_to_all_countries?: bool,
     *     restricted_countries?: list<string>,
     *     carrier_alias?: string,
     *     tracking_number_pattern?: string,
     *     tracking_url?: string,
     *     sort_priority?: int,
     *     external_id?: string,
     * } $body
     * @param RequestOptions $options
     * @return array{
     *     id?: int|null,
     *     success?: bool,
     *     message?: string,
     *     content?: ShippingRates,
     * }
     */
    public function create(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('createShippingRate', 'POST', '/shipping-rates/add', 'required', body: $body), $options);
        /**
         * @var array{
         *     id?: int|null,
         *     success?: bool,
         *     message?: string,
         *     content?: ShippingRates,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Retrieve a shipping rate
     *
     * Retrieves a shipping rate from its unique identifier.
     *
     * @param RequestOptions $options
     * @return ShippingRates
     */
    public function get(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getShippingRate', 'GET', '/shipping-rates/' . Operation::segment($id), 'required'), $options);
        /** @var ShippingRates $result */
        $result = Operation::field($response, 'shipping_rate');

        return $result;
    }

    /**
     * Retrieve a list of shipping rates
     *
     * Returns your shipping rates in their display order. Pages hold a single rate unless you set `limit`.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     *     fields?: string,
     * } $query
     * @param RequestOptions $options
     * @return Page<ShippingRates, Pagination>
     */
    public function list(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('getShippingRates', 'GET', '/shipping-rates', 'required', query: $query), $options);
        /** @var Page<ShippingRates, Pagination> $result */
        $result = Operation::page($response, 'shipping_rates');

        return $result;
    }

    /**
     * Every item of shippingRates->list(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     limit?: int,
     *     fields?: string,
     * } $query
     * @param RequestOptions $options
     * @return \Generator<int, ShippingRates, mixed, void>
     */
    public function iterate(array $query = [], array $options = []): \Generator
    {
        $query['limit'] ??= 100;

        /** @var \Generator<int, ShippingRates, mixed, void> $result */
        $result = Operation::iterate(fn (int $page) => $this->list([...$query, 'page' => $page], $options));

        return $result;
    }
}
