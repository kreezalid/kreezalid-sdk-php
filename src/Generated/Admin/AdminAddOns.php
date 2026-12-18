<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The addOns operations of the Admin API.
 *
 * @phpstan-import-type AddOn from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminAddOns
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Retrieve add-on
     *
     * Returns one add-on.
     *
     * @param RequestOptions $options
     * @return AddOn
     */
    public function get(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getAddOn', 'GET', '/add-ons/' . Operation::segment($id), 'required'), $options);
        /** @var AddOn $result */
        $result = Operation::field($response, 'add_on');

        return $result;
    }

    /**
     * Get add-ons
     *
     * Returns the add-ons of a listing. The list is paginated with `page` and `limit`, without a pagination block in the response. Use `fields` to keep only some fields of each add-on.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     *     fields?: string,
     * } $query
     * @param RequestOptions $options
     * @return list<AddOn>
     */
    public function list(int $id, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('getAddOns', 'GET', '/listings/' . Operation::segment($id) . '/add-ons', 'required', query: $query), $options);
        /** @var list<AddOn> $result */
        $result = Operation::field($response, 'add_ons');

        return $result;
    }

    /**
     * Update add-on
     *
     * Changes the fields you send (`title`, `description`, `price`, `listing_id`) and leaves the others untouched. Returns the updated add-on.
     *
     * @param array{
     *     title?: string,
     *     description?: string,
     *     price?: int|float,
     *     listing_id?: int,
     * } $body
     * @param RequestOptions $options
     * @return AddOn
     */
    public function update(int $id, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateAddOn', 'PATCH', '/add-ons/' . Operation::segment($id), 'required', body: $body), $options);
        /** @var AddOn $result */
        $result = Operation::field($response, 'add_on');

        return $result;
    }
}
