<?php

// Generated from partners-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Partners;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;
use Kreezalid\Page;

/**
 * The shippingRates operations of the Partners API.
 *
 * @phpstan-import-type Pagination from Models
 * @phpstan-import-type ShippingRates from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class PartnersShippingRates
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Retrieve a shipping rate
     *
     * Returns one shipping rate of the marketplace.
     *
     * @param RequestOptions $options
     * @return ShippingRates
     */
    public function get(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getShippingRate', 'GET', '/shipping_rates/' . Operation::segment($id), 'required'), $options);
        /** @var ShippingRates $result */
        $result = Operation::field($response, 'shipping_rate');

        return $result;
    }

    /**
     * Retrieve a list of shipping rates
     *
     * Lists the shipping rates of the marketplace, by display priority. Reduce the payload by listing the fields you need in `fields`.
     *
     * @param array{
     *     fields?: string,
     *     page?: int,
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return Page<ShippingRates, Pagination>
     */
    public function list(array $query = [], array $options = []): Page
    {
        $response = $this->caller->call(new Call('getShippingRates', 'GET', '/shipping_rates', 'required', query: $query), $options);
        /** @var Page<ShippingRates, Pagination> $result */
        $result = Operation::page($response, 'shipping_rates');

        return $result;
    }

    /**
     * Every item of shippingRates->list(), page after page. 100 items a page unless `limit` says otherwise.
     *
     * @param array{
     *     fields?: string,
     *     limit?: int,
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
